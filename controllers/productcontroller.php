<?php

class ProductController extends Controller {
    private $model;

    public function __construct() {
        $this->model = $this->model("productmodel");
    }

    public function index() {
        $records = $this->model->readAll();
        $this->view("products", [
            "products" => $records,
            "flash" => $this->pullFlash(),
        ]);
    }

    public function details($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) { abortRequest(404, 'Product not found.'); }
        $this->view("productdetails", [
            "aproduct" => $aproduct,
        ]);
    }

    public function save() {
        $data = $this->formData('productcontroller');
        $imageName = $this->handleImageUpload($data['product_num'], '', 'productcontroller');
        $data['product_image'] = $imageName;
        $this->model->create($data);
        $this->flash('Product created successfully.', 'success');
        redirectTo('productcontroller');
    }

    public function edit($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) { abortRequest(404, 'Record not found.'); }
        $this->view("products", [
            "aproduct" => $aproduct,
            "products" => $this->model->readAll(),
            "flash" => $this->pullFlash(),
        ]);
    }

    public function update() {
        $original = $this->fields(['original_product_num'])['original_product_num'];
        $existing = $this->model->readById($original);
        if (!$existing) { abortRequest(404, 'Record not found.'); }

        $redirectRoute = 'productcontroller/edit/' . rawurlencode($original);
        $data = $this->formData($redirectRoute);
        $data['original_product_num'] = $original;
        $data['product_image'] = $this->handleImageUpload(
            $data['product_num'],
            (string) ($existing['fld_product_image'] ?? ''),
            $redirectRoute
        );

        $this->model->update($data);
        $this->flash('Product updated successfully.', 'success');
        redirectTo('productcontroller');
    }

    public function delete($id) {
        $aproduct = $this->model->readById($id);
        if (!$aproduct) { abortRequest(404, 'Record not found.'); }
        $this->model->delete($id);
        $this->flash('Product deleted successfully.', 'danger');
        redirectTo('productcontroller');
    }

    private function handleImageUpload($productNum, $existingImage, $redirectRoute) {
        if (!isset($_FILES['product_image'])) {
            return $existingImage;
        }

        $file = $_FILES['product_image'];
        $error = (int) ($file['error'] ?? UPLOAD_ERR_NO_FILE);

        if ($error === UPLOAD_ERR_NO_FILE) {
            return $existingImage;
        }

        if ($error !== UPLOAD_ERR_OK) {
            $this->flash('Upload error: Could not upload the product image (code ' . $error . ').', 'danger');
            redirectTo($redirectRoute);
        }

        $tmpPath = (string) ($file['tmp_name'] ?? '');
        $origName = (string) ($file['name'] ?? '');
        $size = (int) ($file['size'] ?? 0);
        $ext = strtolower(pathinfo($origName, PATHINFO_EXTENSION));
        $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
        $allowedMime = ['image/jpeg', 'image/png', 'image/webp', 'image/gif'];

        $finfo = function_exists('finfo_open') ? @finfo_open(FILEINFO_MIME_TYPE) : false;
        $mime = $finfo ? (string) @finfo_file($finfo, $tmpPath) : '';
        if ($finfo) {
            finfo_close($finfo);
        }
        $imgInfo = is_uploaded_file($tmpPath) ? @getimagesize($tmpPath) : false;
        $detectedMime = $mime !== '' ? $mime : (string) ($imgInfo['mime'] ?? '');

        if (!in_array($ext, $allowedExt, true) || !in_array($detectedMime, $allowedMime, true) || $imgInfo === false) {
            $this->flash('Invalid file upload: Only image files (JPG, JPEG, PNG, WEBP, GIF) are allowed. Non-image files are rejected.', 'danger');
            redirectTo($redirectRoute);
        }

        if ($size > 15 * 1024 * 1024) {
            $this->flash('Image size must not exceed 15 MB.', 'danger');
            redirectTo($redirectRoute);
        }

        $safeId = preg_replace('/[^A-Za-z0-9_-]/', '', $productNum);
        $newFilename = ($safeId !== '' ? $safeId : 'product') . '_' . uniqid() . '.' . $ext;
        $targetDir = __DIR__ . '/../images';
        if (!is_dir($targetDir)) {
            @mkdir($targetDir, 0775, true);
        }

        if (!move_uploaded_file($tmpPath, $targetDir . '/' . $newFilename)) {
            $this->flash('Server error: Unable to store the uploaded image file in images/.', 'danger');
            redirectTo($redirectRoute);
        }

        return $newFilename;
    }

    private function formData($redirectRoute) {
        $data = $this->fields(['product_num', 'product_name', 'product_price', 'product_brand', 'product_screen', 'product_storage', 'product_quantity']);
        if (!preg_match('/^[A-Za-z0-9_-]+$/D', $data['product_num'])) {
            $this->flash('Use letters, numbers, underscores or hyphens in the Product ID.', 'danger');
            redirectTo($redirectRoute);
        }
        if (!is_numeric($data['product_price']) || (float) $data['product_price'] < 0
            || (float) $data['product_price'] > 99999999
            || filter_var($data['product_quantity'], FILTER_VALIDATE_INT, ['options' => ['min_range' => 0, 'max_range' => 2147483647]]) === false
            || !in_array($data['product_brand'], ['Amazon Kindle', 'Kobo', 'reMarkable', 'Sony Reader', 'Barnes & Noble', 'PocketBook'], true)
            || !in_array($data['product_screen'], ['E-Ink Carta', 'E-Ink Kaleido', 'Canvas Paper Display'], true)
            || !in_array($data['product_storage'], ['8 GB', '16 GB', '32 GB', '64 GB'], true)) {
            $this->flash('Please check the product price, quantity and specifications.', 'danger');
            redirectTo($redirectRoute);
        }

        return $data;
    }
}
