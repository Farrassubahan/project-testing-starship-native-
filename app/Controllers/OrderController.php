<?php
declare(strict_types=1);

class OrderController extends Controller
{
    private OrderModel $orderModel;
    private CustomerModel $customerModel;
    private ProductModel $productModel;

    public function __construct()
    {
        $this->orderModel = new OrderModel();
        $this->customerModel = new CustomerModel();
        $this->productModel = new ProductModel();
    }

    public function index(): void
    {
        $search = trim($_GET['q'] ?? '');
        $status = trim($_GET['status'] ?? '');

        $orders = $this->orderModel->getAll($search, $status);

        $this->render('orders/index', [
            'pageTitle' => 'Daftar Order',
            'orders' => $orders,
            'filters' => [
                'q' => $search,
                'status' => $status,
            ],
        ]);
    }

    public function create(): void
    {
        $customers = $this->customerModel->getListForSelect();
        $products = $this->productModel->getActiveForOrder();

        $this->render('orders/create', [
            'pageTitle' => 'Buat Order Baru',
            'customers' => $customers,
            'products' => $products,
            'old' => [
                'customer_id' => '',
                'status' => 'menunggu',
                'notes' => '',
                'items' => [['product_id' => '', 'quantity' => 1]],
            ],
            'errors' => [],
        ]);
    }

    public function store(): void
    {
        $this->requirePostWithCsrf(route_url('orders', 'index'));

        $customerId = (int) ($_POST['customer_id'] ?? 0);
        $status = (string) ($_POST['status'] ?? 'menunggu');
        $notes = trim((string) ($_POST['notes'] ?? ''));

        $productIds = $_POST['product_id'] ?? [];
        $quantities = $_POST['quantity'] ?? [];

        $items = [];
        if (is_array($productIds) && is_array($quantities)) {
            $count = max(count($productIds), count($quantities));
            for ($i = 0; $i < $count; $i++) {
                $pid = (int) ($productIds[$i] ?? 0);
                $qty = (int) ($quantities[$i] ?? 0);
                if ($pid > 0 || $qty > 0) {
                    $items[] = [
                        'product_id' => $pid,
                        'quantity' => max(1, $qty),
                    ];
                }
            }
        }

        $errors = [];
        if ($customerId <= 0 || !$this->customerModel->findById($customerId)) {
            $errors['customer_id'] = 'Pilih pelanggan yang valid.';
        }
        if (!in_array($status, OrderModel::VALID_STATUSES, true)) {
            $errors['status'] = 'Status order tidak valid.';
        }
        if ($items === []) {
            $errors['items'] = 'Tambahkan minimal satu produk ke dalam order.';
        }

        if ($errors === []) {
            try {
                $orderId = $this->orderModel->createOrder($customerId, $items, $status, $notes);
                set_flash('success', 'Order baru berhasil dibuat dan stok produk telah diperbarui.');
                $this->redirect(route_url('orders', 'detail', ['id' => $orderId]));
            } catch (Throwable $e) {
                $errors['general'] = $e->getMessage();
            }
        }

        $this->render('orders/create', [
            'pageTitle' => 'Buat Order Baru',
            'customers' => $this->customerModel->getListForSelect(),
            'products' => $this->productModel->getActiveForOrder(),
            'old' => [
                'customer_id' => (string) $customerId,
                'status' => $status,
                'notes' => $notes,
                'items' => $items !== [] ? $items : [['product_id' => '', 'quantity' => 1]],
            ],
            'errors' => $errors,
        ]);
    }

    public function detail(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $order = $this->orderModel->findWithItems($id);

        if (!$order) {
            set_flash('error', 'Order tidak ditemukan.');
            $this->redirect(route_url('orders', 'index'));
        }

        $this->render('orders/detail', [
            'pageTitle' => 'Detail Order ' . $order['order_code'],
            'order' => $order,
        ]);
    }

    public function updateStatus(): void
    {
        $this->requirePostWithCsrf(route_url('orders', 'index'));

        $id = (int) ($_POST['id'] ?? 0);
        $status = trim((string) ($_POST['status'] ?? ''));
        $notes = array_key_exists('notes', $_POST) ? trim((string) $_POST['notes']) : null;
        $returnTo = trim((string) ($_POST['return_to'] ?? 'detail'));

        try {
            $this->orderModel->updateStatusAndNotes($id, $status, $notes);
            set_flash('success', 'Status order berhasil diperbarui menjadi "' . order_status_label($status) . '".');
        } catch (Throwable $e) {
            set_flash('error', $e->getMessage());
        }

        if ($returnTo === 'dashboard') {
            $this->redirect(route_url('dashboard', 'index'));
        }
        $this->redirect(route_url('orders', 'detail', ['id' => $id]));
    }

    public function delete(): void
    {
        $this->requirePostWithCsrf(route_url('orders', 'index'));
        $id = (int) ($_POST['id'] ?? 0);

        try {
            $this->orderModel->deleteOrder($id);
            set_flash('success', 'Order berhasil dihapus dan stok produk telah dikembalikan.');
        } catch (Throwable $e) {
            set_flash('error', $e->getMessage());
        }

        $this->redirect(route_url('orders', 'index'));
    }
}
