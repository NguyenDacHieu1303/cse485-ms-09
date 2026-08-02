# Kịch bản Test API (Phiếu 09)
Dành cho Postman / HTTPie (Lưu ý: Header `Accept: application/json`)

## 1. Create Category
- **URL**: `POST /lab/categories`
- **Body** (JSON):
```json
{
    "name": "Loa Bluetooth",
    "description": "Các loại loa âm thanh"
}
Expected Status: 201 Created

2. Create Product
URL: POST /lab/products

Body (JSON):

JSON
{
    "category_id": 1,
    "sku": "KB-NEW-01",
    "name": "Bàn phím cơ mới",
    "price": 1500000,
    "qty": 5,
    "description": "Hàng mới về"
}
Expected Status: 201 Created

3. Update Product Price
URL: PUT /lab/products/1

Body (JSON):

JSON
{
    "category_id": 1,
    "sku": "KB-01",
    "name": "Keychron K2 (Cập nhật giá)",
    "price": 2000000,
    "qty": 3,
    "description": "Đã tăng giá theo thị trường"
}
Expected Status: 200 OK

4. Delete Product
URL: DELETE /lab/products/1

Expected Status: 204 No Content

5. Delete Category (Còn sản phẩm - Fail 422)
URL: DELETE /lab/categories/2

Expected Status: 422 Unprocessable Entity (Trả về lỗi "Không thể xóa...")

6. Delete Category (Trống - Success)
URL: DELETE /lab/categories/4

Expected Status: 204 No Content