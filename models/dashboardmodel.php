<?php

class DashboardModel {
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
    }

    public function getSummaryStats() {
        $sql = "SELECT
                (SELECT COUNT(*) FROM tbl_orders_a223536) AS total_orders,
                (SELECT COUNT(*) FROM tbl_products_a223536) AS total_products,
                (SELECT COUNT(*) FROM tbl_customers_a223536) AS total_customers,
                (SELECT COUNT(*) FROM tbl_staffs_a223536) AS total_staffs,
                COALESCE(SUM(d.fld_order_detail_quantity), 0) AS total_units_sold,
                COALESCE(ROUND(SUM(d.fld_order_detail_quantity * p.fld_product_price), 2), 0) AS total_revenue
            FROM tbl_orders_a223536 o
            LEFT JOIN tbl_orders_details_a223536 d ON d.fld_order_num = o.fld_order_num
            LEFT JOIN tbl_products_a223536 p ON p.fld_product_num = d.fld_product_num";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // Theme 1 (Sales Performance Analysis -> Monthly Sales Trend)
    public function getMonthlySalesTrend() {
        $sql = "SELECT
                DATE_FORMAT(o.fld_order_date, '%Y-%m') AS sale_month,
                COUNT(DISTINCT o.fld_order_num) AS order_count,
                COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units_sold,
                COALESCE(ROUND(SUM(d.fld_order_detail_quantity * p.fld_product_price), 2), 0) AS total_revenue
            FROM tbl_orders_a223536 o
            LEFT JOIN tbl_orders_details_a223536 d ON d.fld_order_num = o.fld_order_num
            LEFT JOIN tbl_products_a223536 p ON p.fld_product_num = d.fld_product_num
            WHERE o.fld_order_date IS NOT NULL
            GROUP BY DATE_FORMAT(o.fld_order_date, '%Y-%m')
            ORDER BY sale_month ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Theme 2 (Product Performance Analysis -> Best-Selling Products)
    public function getBestSellingProducts() {
        $sql = "SELECT
                p.fld_product_num,
                p.fld_product_name,
                p.fld_product_brand,
                p.fld_product_screen_type,
                p.fld_product_storage,
                ROUND(p.fld_product_price, 2) AS unit_price,
                p.fld_product_quantity AS current_stock,
                COALESCE(SUM(d.fld_order_detail_quantity), 0) AS units_sold,
                COUNT(DISTINCT d.fld_order_num) AS order_count,
                COALESCE(ROUND(SUM(d.fld_order_detail_quantity * p.fld_product_price), 2), 0) AS total_revenue
            FROM tbl_products_a223536 p
            INNER JOIN tbl_orders_details_a223536 d ON d.fld_product_num = p.fld_product_num
            INNER JOIN tbl_orders_a223536 o ON o.fld_order_num = d.fld_order_num
            GROUP BY p.fld_product_num, p.fld_product_name, p.fld_product_brand,
                     p.fld_product_screen_type, p.fld_product_storage, p.fld_product_price, p.fld_product_quantity
            ORDER BY units_sold DESC, total_revenue DESC, p.fld_product_num ASC";
        $stmt = $this->db->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
