<?php
// Phân loại trạng thái (Hạng thành viên) theo điểm 
function getCustomerTier(int $points): string
{
    if ($points <= 100) {
        return 'Standard'; // Khách hàng tiêu chuẩn
    } elseif ($points <= 500) {
        return 'Gold'; // Khách hàng Vàng
    }
    return 'Diamond'; // Khách hàng Kim Cương
}

// In hoa tên khách hàng 
function formatCustomerName(string $name): string
{
    return strtoupper($name);
}

// Tính tổng điểm của tất cả khách hàng 
function getTotalPoints(array $customers): int
{
    return array_reduce($customers, function ($carry, $customer) {
        return $carry + $customer['points'];
    }, 0);
}

// Lọc danh sách khách hàng VIP (Gold và Diamond) 
function getVIPCustomers(array $customers): array
{
    return array_values(array_filter($customers, function ($customer) {
        return $customer['points'] > 100;
    }));
}

function sortCustomersByPoints(array $customers): array
{
    // Dùng usort để tự định nghĩa cách sắp xếp mảng
    usort($customers, function ($a, $b) {
        return $b['points'] - $a['points'];
    });
    return $customers;
}