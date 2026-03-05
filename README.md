# Spend Sync - Ứng dụng quản lý chi tiêu với Laravel và Vue.js

## 1. Về Dự án

Spend Sync là một ứng dụng theo dõi chi tiêu được xây dựng bằng Laravel và Vue.js. Ứng dụng cho phép người dùng theo dõi các khoản chi tiêu và thu nhập của mình, đồng thời cung cấp một bảng điều khiển (dashboard) để trực quan hóa thói quen chi tiêu. Dự án sử dụng hệ thống API RESTful với Laravel làm backend và Single Page Application với Vue.js làm frontend.

### Chức năng chính

- **Quản lý Danh mục (Category Management):** Cho phép người dùng tạo, chỉnh sửa màu sắc và phân loại danh mục thu/chi mang tính cá nhân hóa.
- **Theo dõi chi tiêu:** Người dùng có thể ghi chép các giao dịch thu/chi vào ứng dụng và gắn nhãn danh mục tương ứng.
- **Biểu đồ Thống kê (Charts):** Cung cấp biểu đồ trực quan (Pie Chart) để người dùng dễ dàng phân tích tỷ trọng chi tiêu dựa trên các danh mục.
- **Bảng điều khiển (Dashboard):** Xem tổng quan số dư, thu nhập và chi phí.
- **Phân trang dữ liệu (Pagination):** Xử lý trơn tru danh sách giao dịch lớn với tính năng phân trang (10 dòng/trang).
- **Xuất báo cáo (Export CSV):** Hỗ trợ xuất toàn bộ dữ liệu giao dịch ra file CSV để phân tích ngoại tuyến.
  
## 2. Công nghệ sử dụng

- **Laravel:** Một framework PHP phổ biến cung cấp cú pháp tối giản và các công cụ mạnh mẽ để xây dựng ứng dụng web.

- **Vue.js:** Một framework JavaScript linh hoạt dùng để xây dựng giao diện người dùng tương tác (UI).

- **Pinia:** Thư viện quản lý state (trạng thái) hiện đại, nhẹ và tối ưu dành riêng cho Vue 3.

- **Bootstrap:** Bộ công cụ frontend đơn giản nhưng mạnh mẽ, giúp thiết kế giao diện responsive siêu nhanh.

- **MySQL:** Hệ quản trị cơ sở dữ liệu quan hệ bảo mật để lưu trữ dữ liệu giao dịch và người dùng.

## 3. Hướng dẫn Cài đặt (Setup)

Để chạy dự án này ở môi trường dev trên máy tính, hãy làm theo các bước sau:

1. **Clone Repository:** Tải mã nguồn của dự án về máy bằng dòng lệnh sau:

   ```shell
   git clone https://github.com/nguyenquyhoang20/spend-sync-main.git
   ```

2. **Cài đặt thư viện Backend và Frontend:** Lần lượt truy cập vào các thư mục để cài đặt module:

   ```shell
      cd backend
      composer install
   ```

   ```shell
      cd ../frontend
      npm install
   ```

3. **Cấu hình Môi trường Backend (.env):** Trong thư mục `backend/`, copy file mẫu để tạo file thiết lập `.env`:

   ```shell
      cp .env.example .env
   ```
   
   Tiếp theo, tạo App Key cho dự án Laravel:
   ```shell
      php artisan key:generate
   ```
   
   *(Lưu ý: Mở file `.env` vừa tạo để cấu hình các thông số Database như DB_DATABASE, DB_USERNAME, DB_PASSWORD sao cho khớp với MySQL của bạn)*.

4. **Chạy Migration và Seed Database:** Chạy lệnh để tạo các bảng database và dữ liệu người dùng ảo:

   ```shell
      php artisan migrate --seed
   ```

5. **Khởi động Server:** Bật song song 2 terminal để chạy cùng lúc Backend và Frontend:

   *Terminal 1 (Backend)*
   ```shell
      cd backend
      php artisan serve
   ```

   *Terminal 2 (Frontend)*
   ```shell
      cd frontend
      npm run dev
   ```
   
6. **Truy cập Ứng dụng:** Mở trình duyệt và trải nghiệm dự án của bạn tại đây: `http://localhost:3000`.

## Ảnh demo:

*(Bạn hãy tải các ảnh chụp màn hình dự án và chèn link vào đây nhé)*
