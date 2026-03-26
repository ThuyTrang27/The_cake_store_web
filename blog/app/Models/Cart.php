<?php

namespace App\Models;

class Cart
{
    public $items = null;
    public $totalQty = 0;
    public $totalPrice = 0;

    public function __construct($oldCart)
    {
        if ($oldCart) {
            $this->items = $oldCart->items;
            $this->totalQty = $oldCart->totalQty;
            $this->totalPrice = $oldCart->totalPrice;
        }
    }

    public function add($item, $id)
    {
        // Xác định giá sản phẩm (ưu tiên giá khuyến mãi)
        $price = ($item->promotion_price != 0) ? $item->promotion_price : $item->unit_price;

        $giohang = ['qty' => 0, 'price' => $price, 'item' => $item];

        if ($this->items && array_key_exists($id, $this->items)) {
            $giohang = $this->items[$id];
        }

        $giohang['qty']++;
        $giohang['price'] = $price * $giohang['qty'];

        $this->items[$id] = $giohang;
        $this->totalQty++;
        $this->totalPrice += $price;
    }

    public function removeItem($id)
    {
        // Giảm tổng số lượng của giỏ hàng đi bằng số lượng của món hàng đó
        $this->totalQty -= $this->items[$id]['qty'];
        // Giảm tổng giá tiền của giỏ hàng đi bằng giá của món hàng đó
        $this->totalPrice -= $this->items[$id]['price'];
        // Xóa bỏ sản phẩm đó khỏi danh sách items
        unset($this->items[$id]);
    }
}
