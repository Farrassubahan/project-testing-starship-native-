<?php
declare(strict_types=1);

class ProductController extends Controller
{
    private ProductModel $model;

    public function __construct()
    {
        $this->model = new ProductModel();
    }

    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $category = trim($_GET['category'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $products = $this->model->getAll($search, $category, $status);
        $categories = $this->model->getCategories();

        $this->render('products/index', [
            'pageTitle' => 'Katalog Produk',
            'products' => $products,
            'categories' => $categories,
            'filters' => [
                'q' => $search,
                'category' => $category,
                'status' => $status,
            ],
        ]);
    }

    public function create(): void
    {
        $this->render('products/form', [
            'pageTitle' => 'Tambah Produk Baru',
            'mode' => 'create',
            'product' => [
                'id' => 0,
                'sku' => '',
                'name' => '',
                'category' => '',
                'price' => '',
                'stock' => '0',
                'unit' => 'pcs',
                'status' => 'aktif',
                'description' => '',
            ],
            'errors' => [],
            'categories' => $this->model->getCategories(),
        ]);
    }

    public function store(): void
    {
        $this->requirePostWithCsrf(route_url('products', 'index'));

        $input = $this->collectInput();
        $errors = $this->validate($input);

        if ($errors !== []) {
            $this->render('products/form', [
                'pageTitle' => 'Tambah Produk Baru',
                'mode' => 'create',
                'product' => array_merge(['id' => 0], $input),
                'errors' => $errors,
                'categories' => $this->model->getCategories(),
            ]);
            return;
        }

        $this->model->create($input);
        set_flash('success', 'Produk "' . $input['name'] . '" berhasil ditambahkan.');
        $this->redirect(route_url('products', 'index'));
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $product = $this->model->findById($id);
        if (!$product) {
            set_flash('error', 'Produk tidak ditemukan.');
            $this->redirect(route_url('products', 'index'));
        }

        $this->render('products/form', [
            'pageTitle' => 'Ubah Produk',
            'mode' => 'edit',
            'product' => $product,
            'errors' => [],
            'categories' => $this->model->getCategories(),
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $this->requirePostWithCsrf(route_url('products', 'index'));

        $existing = $this->model->findById($id);
        if (!$existing) {
            set_flash('error', 'Produk yang ingin diubah tidak ditemukan.');
            $this->redirect(route_url('products', 'index'));
        }

        $input = $this->collectInput();
        $errors = $this->validate($input, $id);

        if ($errors !== []) {
            $this->render('products/form', [
                'pageTitle' => 'Ubah Produk',
                'mode' => 'edit',
                'product' => array_merge(['id' => $id], $input),
                'errors' => $errors,
                'categories' => $this->model->getCategories(),
            ]);
            return;
        }

        $this->model->update($id, $input);
        set_flash('success', 'Perubahan produk "' . $input['name'] . '" berhasil disimpan.');
        $this->redirect(route_url('products', 'index'));
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf(route_url('products', 'index'));
        $id = (int) ($_POST['id'] ?? 0);

        $product = $this->model->findById($id);
        if (!$product) {
            set_flash('error', 'Produk tidak ditemukan.');
            $this->redirect(route_url('products', 'index'));
        }

        if ($this->model->isUsedInOrders($id)) {
            set_flash(
                'error',
                'Produk "' . $product['name'] . '" sudah tercatat dalam riwayat order. Ubah status menjadi Nonaktif jika tidak ingin dijual lagi.'
            );
            $this->redirect(route_url('products', 'index'));
        }

        $this->model->delete($id);
        set_flash('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
        $this->redirect(route_url('products', 'index'));
    }

    private function collectInput(): array
    {
        return [
            'sku' => strtoupper(trim((string) ($_POST['sku'] ?? ''))),
            'name' => trim((string) ($_POST['name'] ?? '')),
            'category' => trim((string) ($_POST['category'] ?? '')),
            'price' => trim((string) ($_POST['price'] ?? '')),
            'stock' => trim((string) ($_POST['stock'] ?? '0')),
            'unit' => trim((string) ($_POST['unit'] ?? 'pcs')),
            'status' => ($_POST['status'] ?? 'aktif') === 'nonaktif' ? 'nonaktif' : 'aktif',
            'description' => trim((string) ($_POST['description'] ?? '')),
        ];
    }

    private function validate(array $input, ?int $excludeId = null): array
    {
        $errors = [];

        if ($input['sku'] === '') {
            $errors['sku'] = 'Kode SKU wajib diisi.';
        } elseif (strlen($input['sku']) > 40) {
            $errors['sku'] = 'Kode SKU maksimal 40 karakter.';
        } elseif ($this->model->existsSku($input['sku'], $excludeId)) {
            $errors['sku'] = 'Kode SKU ini sudah dipakai produk lain.';
        }

        if ($input['name'] === '') {
            $errors['name'] = 'Nama produk wajib diisi.';
        } elseif (strlen($input['name']) > 150) {
            $errors['name'] = 'Nama produk maksimal 150 karakter.';
        }

        if ($input['category'] === '') {
            $errors['category'] = 'Kategori produk wajib diisi.';
        }

        if ($input['price'] === '' || !is_numeric($input['price']) || (float) $input['price'] < 0) {
            $errors['price'] = 'Harga harus berupa angka 0 atau lebih.';
        }

        if ($input['stock'] === '' || filter_var($input['stock'], FILTER_VALIDATE_INT) === false || (int) $input['stock'] < 0) {
            $errors['stock'] = 'Stok harus berupa bilangan bulat 0 atau lebih.';
        }

        if ($input['unit'] === '') {
            $errors['unit'] = 'Satuan unit wajib diisi (contoh: pcs, pack, botol).';
        }

        return $errors;
    }
}
