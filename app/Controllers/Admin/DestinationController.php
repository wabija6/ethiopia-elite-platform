<?php

declare(strict_types=1);

namespace App\Controllers\Admin;

use App\Core\Csrf;
use App\Core\Database;
use App\Core\Env;
use App\Services\Media\CloudinaryImageStorage;
use App\Core\Request;
use App\Core\Response;
use App\Repositories\DestinationMediaRepository;
use App\Repositories\DestinationRepository;
use App\Services\Authentication\AuthService;
use PDO;

final class DestinationController
{
    private DestinationRepository $destinations;
    private DestinationMediaRepository $media;
    private AuthService $auth;
    private PDO $pdo;

    /** Files moved during the current request, for failure cleanup. */
    private array $uploadedFilesForCleanup = [];

    private const GALLERY_CATEGORIES = [
        'attractions' => [
            'title' => 'Attractions',
            'description' => 'Historical sites, landmarks and attractions.',
            'sort' => 1,
        ],
        'nature' => [
            'title' => 'Nature and Landscapes',
            'description' => 'Natural scenery, mountains, waterfalls and landscapes.',
            'sort' => 2,
        ],
        'wildlife' => [
            'title' => 'Wildlife',
            'description' => 'Wildlife and biodiversity.',
            'sort' => 3,
        ],
        'culture' => [
            'title' => 'Culture and Heritage',
            'description' => 'Cultural traditions, heritage and local life.',
            'sort' => 4,
        ],
        'accommodation' => [
            'title' => 'Accommodation',
            'description' => 'Hotels, lodges and places to stay.',
            'sort' => 5,
        ],
        'food' => [
            'title' => 'Food and Dining',
            'description' => 'Local cuisine and dining experiences.',
            'sort' => 6,
        ],
    ];

    public function __construct(
        ?DestinationRepository $destinations = null,
        ?AuthService $auth = null,
        ?DestinationMediaRepository $media = null
    ) {
        $this->pdo = Database::connection();
        $this->destinations = $destinations ?? new DestinationRepository($this->pdo);
        $this->media = $media ?? new DestinationMediaRepository($this->pdo);
        $this->auth = $auth ?? new AuthService();
    }

    private function requireAdmin(): ?array
    {
        $user = $this->auth->user();

        if ($user === null || ($user['role'] ?? '') !== 'admin') {
            return null;
        }

        return $user;
    }

    public function index(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $search = $request->query('search', '');
        $status = $request->query('status', '');

        $search = is_string($search) ? trim($search) : '';
        $status = is_string($status) ? $status : '';

        if (!in_array($status, ['', 'published', 'draft'], true)) {
            $status = '';
        }

        $perPage = 10;

        $page = filter_var(
            $request->query('page', 1),
            FILTER_VALIDATE_INT
        );

        $page = $page === false ? 1 : max(1, $page);

        $total = $this->destinations->countAdminList($search, $status);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($page, $totalPages);

        $destinationRows = $this->destinations->getAdminList(
            $search,
            $status,
            $perPage,
            ($page - 1) * $perPage
        );

        $counts = $this->destinations->getAdminCounts();
        $currentPage = $page;
        $currentSearch = $search;
        $currentStatus = $status;

        ob_start();
        require BASE_PATH . '/resources/views/admin/destinations/index.php';
        $html = ob_get_clean();

        return $html === false
            ? Response::html('Unable to load destinations.', 500)
            : Response::html($html);
    }

    public function create(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $errors = $_SESSION['destination_form_errors'] ?? [];
        $oldInput = $_SESSION['destination_old_input'] ?? [];

        unset(
            $_SESSION['destination_form_errors'],
            $_SESSION['destination_old_input']
        );

        if (!is_array($errors)) {
            $errors = [];
        }

        if (!is_array($oldInput)) {
            $oldInput = [];
        }

        ob_start();
        require BASE_PATH . '/resources/views/admin/destinations/create.php';
        $html = ob_get_clean();

        return $html === false
            ? Response::html('Unable to load creation form.', 500)
            : Response::html($html);
    }

    /**
     * Create a destination and save its uploaded media.
     */
    public function store(Request $request): Response
    {
        if ($this->requireAdmin() === null) {
            return Response::redirect('/admin/login');
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            $_SESSION['destination_form_errors'] = [
                'Your session expired. Please refresh the form and try again.',
            ];

            return Response::redirect('/admin/destinations/create');
        }

        $data = $this->validatedInput($request);

        if ($data['errors'] !== []) {
            $_SESSION['destination_form_errors'] = $data['errors'];
            $_SESSION['destination_old_input'] = $data['input'];

            return Response::redirect('/admin/destinations/create');
        }

        $this->uploadedFilesForCleanup = [];

        try {
            $this->pdo->beginTransaction();

            $slug = $this->uniqueSlug($data['input']['name']);

            $destinationId = $this->destinations->create([
                'name' => $data['input']['name'],
                'slug' => $slug,
                'category' => $data['input']['category'],
                'description' => $data['input']['description'],
                'image' => '',
                'status' => $data['input']['status'],
            ]);

            $this->saveDestinationMedia(
                $destinationId,
                true
            );

            $this->saveTextItems(
                $destinationId,
                'highlights'
            );

            $this->saveTextItems(
                $destinationId,
                'experiences'
            );

            $this->pdo->commit();

            $this->uploadedFilesForCleanup = [];

            $_SESSION['admin_destination_message'] =
                'Destination and its media were saved successfully.';

            $_SESSION['admin_destination_message_type'] = 'success';

            return Response::redirect('/admin/destinations');

        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            $this->cleanupUploadedFiles();

            error_log(
                'Destination creation failed: ' . $exception->getMessage()
            );

            $_SESSION['destination_form_errors'] = [
                $exception instanceof \InvalidArgumentException
                    ? $exception->getMessage()
                    : 'The destination could not be saved. Check the uploaded files and try again.',
            ];

            $_SESSION['destination_old_input'] = $data['input'];

            return Response::redirect('/admin/destinations/create');
        }
    }

    public function edit(Request $request): Response
    {
        $admin = $this->requireAdmin();

        if ($admin === null) {
            return Response::redirect('/admin/login');
        }

        $id = filter_var(
            $request->query('id'),
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            return Response::redirect('/admin/destinations');
        }

        $destination = $this->destinations->findAdminById($id);

        if ($destination === null) {
            $_SESSION['admin_destination_message'] = 'Destination not found.';
            $_SESSION['admin_destination_message_type'] = 'error';

            return Response::redirect('/admin/destinations');
        }

        $errors = $_SESSION['destination_form_errors'] ?? [];
        $oldInput = $_SESSION['destination_old_input'] ?? [];

        unset(
            $_SESSION['destination_form_errors'],
            $_SESSION['destination_old_input']
        );

        if (!is_array($errors)) {
            $errors = [];
        }

        if (!is_array($oldInput)) {
            $oldInput = [];
        }

        ob_start();
        require BASE_PATH . '/resources/views/admin/destinations/edit.php';
        $html = ob_get_clean();

        return $html === false
            ? Response::html('Unable to load editing form.', 500)
            : Response::html($html);
    }

    /**
     * Update destination information and optionally append new media.
     */
    public function update(Request $request): Response
    {
        if ($this->requireAdmin() === null) {
            return Response::redirect('/admin/login');
        }

        $id = filter_var(
            $request->input('id'),
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            return Response::redirect('/admin/destinations');
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            $_SESSION['destination_form_errors'] = [
                'Your session expired. Please refresh the form and try again.',
            ];

            return Response::redirect(
                '/admin/destinations/edit?id=' . $id
            );
        }

        $destination = $this->destinations->findById($id);

        if ($destination === null) {
            return Response::redirect('/admin/destinations');
        }

        $data = $this->validatedInput($request);

        if ($data['errors'] !== []) {
            $_SESSION['destination_form_errors'] = $data['errors'];
            $_SESSION['destination_old_input'] = $data['input'];

            return Response::redirect(
                '/admin/destinations/edit?id=' . $id
            );
        }

        $this->uploadedFilesForCleanup = [];

        try {
            $this->pdo->beginTransaction();

            $slug = $this->uniqueSlug(
                $data['input']['name'],
                $id
            );

            $this->destinations->update($id, [
                'name' => $data['input']['name'],
                'slug' => $slug,
                'category' => $data['input']['category'],
                'description' => $data['input']['description'],
                'status' => $data['input']['status'],
            ]);

            $this->saveDestinationMedia($id, false);

            $this->saveTextItems($id, 'highlights');
            $this->saveTextItems($id, 'experiences');

            $this->pdo->commit();

            $this->uploadedFilesForCleanup = [];

            $_SESSION['admin_destination_message'] =
                'Destination updated successfully.';

            $_SESSION['admin_destination_message_type'] = 'success';

            return Response::redirect(
                '/admin/destinations/edit?id=' . $id
            );

        } catch (\Throwable $exception) {
            if ($this->pdo->inTransaction()) {
                $this->pdo->rollBack();
            }

            $this->cleanupUploadedFiles();

            error_log(
                'Destination update failed: ' . $exception->getMessage()
            );

            $_SESSION['destination_form_errors'] = [
                $exception instanceof \InvalidArgumentException
                    ? $exception->getMessage()
                    : 'The destination could not be updated. Check the uploaded files and try again.',
            ];

            $_SESSION['destination_old_input'] = $data['input'];

            return Response::redirect(
                '/admin/destinations/edit?id=' . $id
            );
        }
    }

    public function destroy(Request $request): Response
    {
        if ($this->requireAdmin() === null) {
            return Response::redirect('/admin/login');
        }

        if (!Csrf::verify($request->input('csrf_token'))) {
            $_SESSION['admin_destination_message'] =
                'Security verification failed. Please try again.';

            $_SESSION['admin_destination_message_type'] = 'error';

            return Response::redirect('/admin/destinations');
        }

        $id = filter_var(
            $request->input('id'),
            FILTER_VALIDATE_INT
        );

        if ($id === false || $id <= 0) {
            return Response::redirect('/admin/destinations');
        }

        try {
            $deleted = $this->destinations->delete($id);

            $_SESSION['admin_destination_message'] = $deleted
                ? 'Destination deleted successfully.'
                : 'Destination not found.';

            $_SESSION['admin_destination_message_type'] =
                $deleted ? 'success' : 'error';

        } catch (\Throwable $exception) {
            error_log(
                'Destination deletion failed: ' . $exception->getMessage()
            );

            $_SESSION['admin_destination_message'] =
                'The destination could not be deleted.';

            $_SESSION['admin_destination_message_type'] = 'error';
        }

        return Response::redirect('/admin/destinations');
    }

    /**
     * Save the cover image, videos and categorized gallery uploads.
     */
    private function saveDestinationMedia(
        int $destinationId,
        bool $isNew
    ): void {
        $cover = $_FILES['image'] ?? null;

        if (is_array($cover) && ($cover['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
            $filename = $this->storeUploadedFile($cover, 'image');
            $this->media->setCoverImage($destinationId, $filename);

        } elseif ($isNew) {
            throw new \InvalidArgumentException(
                'Please select a main destination image.'
            );
        }

        $existingVideos = $isNew
            ? []
            : ($this->destinations->findAdminById($destinationId)['videos'] ?? []);

        $hasPrimaryVideo = false;

        foreach ($existingVideos as $existingVideo) {
            if ((int) ($existingVideo['is_primary'] ?? 0) === 1) {
                $hasPrimaryVideo = true;
                break;
            }
        }

        $videoFiles = $this->getMultipleUploads('videos');

        foreach ($videoFiles as $index => $file) {
            if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                continue;
            }

            $filename = $this->storeUploadedFile($file, 'video');

            $primary = !$hasPrimaryVideo;

            $this->media->addVideo(
                $destinationId,
                $filename,
                $primary,
                count($existingVideos) + $index
            );

            if ($primary) {
                $hasPrimaryVideo = true;
            }
        }

        $galleryFiles = $this->getGalleryUploads();

        foreach ($galleryFiles as $categoryKey => $files) {
            if (!isset(self::GALLERY_CATEGORIES[$categoryKey])) {
                throw new \InvalidArgumentException(
                    'An invalid gallery category was submitted.'
                );
            }

            $category = self::GALLERY_CATEGORIES[$categoryKey];

            $categoryId = null;
            $sortOrder = 0;

            foreach ($files as $file) {
                if (($file['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
                    continue;
                }

                if ($categoryId === null) {
                    $categoryId = $this->media->getOrCreateGalleryCategory(
                        $destinationId,
                        $categoryKey,
                        $category['title'],
                        $category['description'],
                        $category['sort']
                    );
                }

                $filename = $this->storeUploadedFile($file, 'image');

                $this->media->addGalleryImage(
                    $categoryId,
                    $filename,
                    $sortOrder++
                );
            }
        }
    }

    /**
     * Store one validated image or video in its public asset directory.
     */
    private function storeUploadedFile(
        array $file,
        string $kind
    ): string {
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error !== UPLOAD_ERR_OK) {
            $message = match ($error) {
                UPLOAD_ERR_INI_SIZE,
                UPLOAD_ERR_FORM_SIZE => 'An uploaded file exceeds the permitted size.',
                UPLOAD_ERR_PARTIAL => 'A file was only partially uploaded. Please try again.',
                UPLOAD_ERR_NO_TMP_DIR => 'The server upload temporary directory is missing.',
                UPLOAD_ERR_CANT_WRITE => 'The server could not write an uploaded file.',
                UPLOAD_ERR_EXTENSION => 'A server extension stopped the upload.',
                default => 'A file upload failed.',
            };

            throw new \InvalidArgumentException($message);
        }

        $temporaryPath = (string) ($file['tmp_name'] ?? '');

        if (
            $temporaryPath === '' ||
            !is_uploaded_file($temporaryPath)
        ) {
            throw new \InvalidArgumentException(
                'An uploaded file could not be verified.'
            );
        }

        $size = (int) ($file['size'] ?? 0);

        if ($size <= 0) {
            throw new \InvalidArgumentException(
                'An uploaded file is empty.'
            );
        }

        $maxSize = $kind === 'video'
            ? 200 * 1024 * 1024
            : 10 * 1024 * 1024;

        if ($size > $maxSize) {
            throw new \InvalidArgumentException(
                $kind === 'video'
                    ? 'Each video must be 200 MB or smaller.'
                    : 'Each image must be 10 MB or smaller.'
            );
        }

        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($temporaryPath);

        $allowed = $kind === 'video'
            ? ['video/mp4' => 'mp4']
            : [
                'image/jpeg' => 'jpg',
                'image/png' => 'png',
                'image/webp' => 'webp',
            ];

        if (!is_string($mime) || !isset($allowed[$mime])) {
            throw new \InvalidArgumentException(
                $kind === 'video'
                    ? 'Only valid MP4 video files are accepted.'
                    : 'Only valid JPEG, PNG and WebP images are accepted.'
            );
        }

        $extension = strtolower(
            pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION)
        );

        $validExtensions = $kind === 'video'
            ? ['mp4']
            : ['jpg', 'jpeg', 'png', 'webp'];

        if (!in_array($extension, $validExtensions, true)) {
            throw new \InvalidArgumentException(
                'The uploaded file extension does not match an accepted format.'
            );
        }

        $directory = BASE_PATH . (
            $kind === 'video'
                ? '/public/assets/videos'
                : '/public/assets/images'
        );

        // Public images go to Cloudinary when credentials are configured.
        // Videos and local development uploads remain on the local server.
        if (
            $kind === 'image' &&
            Env::get('CLOUDINARY_CLOUD_NAME') &&
            Env::get('CLOUDINARY_API_KEY') &&
            Env::get('CLOUDINARY_API_SECRET')
        ) {
            $storage = new CloudinaryImageStorage();

            $identifier = $storage->upload(
                $temporaryPath,
                'ethiopia-elite/destinations'
            );

            $this->uploadedFilesForCleanup[] = [
                'type' => 'cloudinary',
                'identifier' => $identifier,
            ];

            return $identifier;
        }

        $directory = BASE_PATH . (
            $kind === 'video'
                ? '/public/assets/videos'
                : '/public/assets/images'
        );

        if (
            !is_dir($directory) &&
            !mkdir($directory, 0755, true) &&
            !is_dir($directory)
        ) {
            throw new \RuntimeException(
                'The destination media directory could not be created.'
            );
        }

        $filename = bin2hex(random_bytes(16))
            . '.'
            . $allowed[$mime];

        $target = $directory . DIRECTORY_SEPARATOR . $filename;

        if (!move_uploaded_file($temporaryPath, $target)) {
            throw new \RuntimeException(
                'The uploaded file could not be saved.'
            );
        }

        $this->uploadedFilesForCleanup[] = [
            'type' => 'local',
            'path' => $target,
        ];

        return $filename;
    }

    /**
     * Normalize the videos[] PHP upload structure.
     */
    private function getMultipleUploads(string $field): array
    {
        $uploads = $_FILES[$field] ?? null;

        if (!is_array($uploads) || !isset($uploads['name'])) {
            return [];
        }

        if (!is_array($uploads['name'])) {
            return [$uploads];
        }

        $files = [];

        foreach ($uploads['name'] as $index => $name) {
            $files[] = [
                'name' => $name,
                'type' => $uploads['type'][$index] ?? '',
                'tmp_name' => $uploads['tmp_name'][$index] ?? '',
                'error' => $uploads['error'][$index] ?? UPLOAD_ERR_NO_FILE,
                'size' => $uploads['size'][$index] ?? 0,
            ];
        }

        return $files;
    }

    /**
     * Normalize the nested gallery[category][] upload structure.
     */
    private function getGalleryUploads(): array
    {
        $uploads = $_FILES['gallery'] ?? null;

        if (
            !is_array($uploads) ||
            !isset($uploads['name']) ||
            !is_array($uploads['name'])
        ) {
            return [];
        }

        $result = [];

        foreach ($uploads['name'] as $category => $names) {
            if (!is_array($names)) {
                continue;
            }

            foreach ($names as $index => $name) {
                $result[$category][] = [
                    'name' => $name,
                    'type' => $uploads['type'][$category][$index] ?? '',
                    'tmp_name' => $uploads['tmp_name'][$category][$index] ?? '',
                    'error' => $uploads['error'][$category][$index] ?? UPLOAD_ERR_NO_FILE,
                    'size' => $uploads['size'][$category][$index] ?? 0,
                ];
            }
        }

        return $result;
    }

    /**
     * Save newline-separated highlights or experiences.
     */
    private function saveTextItems(
        int $destinationId,
        string $field
    ): void {
        if (!in_array($field, ['highlights', 'experiences'], true)) {
            return;
        }

        $value = $_POST[$field] ?? '';

        if (is_string($value)) {
            $items = preg_split('/\r\n|\r|\n/', $value) ?: [];
        } elseif (is_array($value)) {
            $items = $value;
        } else {
            return;
        }

        foreach ($items as $index => $item) {
            if (!is_string($item)) {
                continue;
            }

            $item = trim($item);

            if ($item === '') {
                continue;
            }

            if ($field === 'highlights') {
                $this->media->addHighlight(
                    $destinationId,
                    $item,
                    (int) $index
                );
            } else {
                $this->media->addExperience(
                    $destinationId,
                    $item,
                    (int) $index
                );
            }
        }
    }

    /**
     * Remove files moved during a failed database transaction.
     */
    private function cleanupUploadedFiles(): void
    {
        foreach ($this->uploadedFilesForCleanup as $file) {
            if (($file['type'] ?? '') === 'cloudinary') {
                try {
                    $storage = new CloudinaryImageStorage();
                    $storage->delete($file['identifier']);
                } catch (\Throwable $exception) {
                    error_log(
                        'Cloudinary cleanup failed: ' . $exception->getMessage()
                    );
                }

                continue;
            }

            $path = $file['path'] ?? '';

            if (is_string($path) && is_file($path)) {
                @unlink($path);
            }
        }

        $this->uploadedFilesForCleanup = [];
    }

    private function validatedInput(Request $request): array
    {
        $name = $request->input('name', '');
        $category = $request->input('category', '');
        $description = $request->input('description', '');
        $status = $request->input('status', 'draft');

        $input = [
            'name' => is_string($name) ? trim($name) : '',
            'category' => is_string($category) ? trim($category) : '',
            'description' => is_string($description) ? trim($description) : '',
            'status' => is_string($status) ? $status : 'draft',
        ];

        $errors = [];

        if (
            $input['name'] === '' ||
            mb_strlen($input['name']) > 180
        ) {
            $errors[] = 'Destination name is required and must not exceed 180 characters.';
        }

        if (
            $input['category'] === '' ||
            mb_strlen($input['category']) > 120
        ) {
            $errors[] = 'Category is required and must not exceed 120 characters.';
        }

        if ($input['description'] === '') {
            $errors[] = 'Destination description is required.';
        }

        if (!in_array($input['status'], ['draft', 'published'], true)) {
            $errors[] = 'Please select a valid publishing status.';
        }

        return [
            'input' => $input,
            'errors' => $errors,
        ];
    }

    private function uniqueSlug(
        string $name,
        int $excludeId = 0
    ): string {
        $base = $this->generateSlug($name);
        $slug = $base;
        $suffix = 2;

        while ($this->destinations->slugExists($slug, $excludeId)) {
            $slug = $base . '-' . $suffix;
            $suffix++;
        }

        return $slug;
    }

    private function generateSlug(string $name): string
    {
        $slug = mb_strtolower(trim($name));

        $slug = preg_replace(
            '/[^\p{L}\p{N}]+/u',
            '-',
            $slug
        ) ?? '';

        $slug = trim($slug, '-');

        return $slug !== '' ? $slug : 'destination';
    }
}
