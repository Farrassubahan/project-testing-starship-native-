<?php
declare(strict_types=1);

class DashboardController extends Controller
{
    public function index(): void
    {
        $model = new DashboardModel();

        $summary = $model->getSummary();
        $actionableOrders = $model->getActionableOrders(8);
        $lowStockProducts = $model->getLowStockProducts(10, 6);
        $topProducts = $model->getTopProducts(5);

        $this->render('dashboard/index', [
            'pageTitle' => 'Dashboard Operasional',
            'summary' => $summary,
            'actionableOrders' => $actionableOrders,
            'lowStockProducts' => $lowStockProducts,
            'topProducts' => $topProducts,
        ]);
    }
}
