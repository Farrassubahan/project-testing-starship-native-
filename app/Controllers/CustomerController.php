<?php
declare(strict_types=1);

class CustomerController extends Controller
{
    private CustomerModel $model;

    public function __construct()
    {
        $this->model = new CustomerModel();
    }

    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $customers = $this->model->getAll($search);

        $this->render('customers/index', [
            'pageTitle' => 'Data Pelanggan',
            'customers' => $customers,
            'search' => $search,
        ]);
    }

    public function create(): void
    {
        $this->render('customers/form', [
            'pageTitle' => 'Tambah Pelanggan',
            'mode' => 'create',
            'customer' => [
                'id' => 0,
                'name' => '',
                'email' => '',
                'phone' => '',
                'city' => '',
                'address' => '',
            ],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $this->requirePostWithCsrf(route_url('customers', 'index'));

        $input = $this->collectInput();
        $errors = $this->validate($input);

        if ($errors !== []) {
            $this->render('customers/form', [
                'pageTitle' => 'Tambah Pelanggan',
                'mode' => 'create',
                'customer' => array_merge(['id' => 0], $input),
                'errors' => $errors,
            ]);
            return;
        }

        $this->model->create($input);
        set_flash('success', 'Pelanggan "' . $input['name'] . '" berhasil ditambahkan.');
        $this->redirect(route_url('customers', 'index'));
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $customer = $this->model->findById($id);
        if (!$customer) {
            set_flash('error', 'Data pelanggan tidak ditemukan.');
            $this->redirect(route_url('customers', 'index'));
        }

        $this->render('customers/form', [
            'pageTitle' => 'Ubah Pelanggan',
            'mode' => 'edit',
            'customer' => $customer,
            'errors' => [],
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_POST['id'] ?? $_GET['id'] ?? 0);
        $this->requirePostWithCsrf(route_url('customers', 'index'));

        $existing = $this->model->findById($id);
        if (!$existing) {
            set_flash('error', 'Data pelanggan tidak ditemukan.');
            $this->redirect(route_url('customers', 'index'));
        }

        $input = $this->collectInput();
        $errors = $this->validate($input, $id);

        if ($errors !== []) {
            $this->render('customers/form', [
                'pageTitle' => 'Ubah Pelanggan',
                'mode' => 'edit',
                'customer' => array_merge(['id' => $id], $input),
                'errors' => $errors,
            ]);
            return;
        }

        $this->model->update($id, $input);
        set_flash('success', 'Data pelanggan "' . $input['name'] . '" berhasil diperbarui.');
        $this->redirect(route_url('customers', 'index'));
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf(route_url('customers', 'index'));
        $id = (int) ($_POST['id'] ?? 0);

        $customer = $this->model->findById($id);
        if (!$customer) {
            set_flash('error', 'Data pelanggan tidak ditemukan.');
            $this->redirect(route_url('customers', 'index'));
        }

        if ($this->model->hasOrders($id)) {
            set_flash(
                'error',
                'Pelanggan "' . $customer['name'] . '" memiliki riwayat transaksi order sehingga tidak bisa dihapus.'
            );
            $this->redirect(route_url('customers', 'index'));
        }

        $this->model->delete($id);
        set_flash('success', 'Pelanggan "' . $customer['name'] . '" berhasil dihapus.');
        $this->redirect(route_url('customers', 'index'));
    }

    private function collectInput(): array
    {
        return [
            'name' => trim((string) ($_POST['name'] ?? '')),
            'email' => strtolower(trim((string) ($_POST['email'] ?? ''))),
            'phone' => trim((string) ($_POST['phone'] ?? '')),
            'city' => trim((string) ($_POST['city'] ?? '')),
            'address' => trim((string) ($_POST['address'] ?? '')),
        ];
    }

    private function validate(array $input, ?int $excludeId = null): array
    {
        $errors = [];

        if ($input['name'] === '') {
            $errors['name'] = 'Nama pelanggan wajib diisi.';
        }

        if ($input['email'] === '' || !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Format alamat email tidak valid.';
        } elseif ($this->model->existsEmail($input['email'], $excludeId)) {
            $errors['email'] = 'Email ini sudah terdaftar pada pelanggan lain.';
        }

        if ($input['phone'] === '') {
            $errors['phone'] = 'Nomor telepon wajib diisi.';
        }

        if ($input['city'] === '') {
            $errors['city'] = 'Kota wajib diisi.';
        }

        return $errors;
    }
}
