# Nhat Bean

Portfolio tiếng Việt tại [nhatbean.cv](https://nhatbean.cv/), chạy PHP 8.2 và JavaScript thuần. GSAP 3.15.1 và ScrollTrigger chạy từ thư mục assets. Không cần Node hay cơ sở dữ liệu khi chạy.

## Chạy thử

Từ thư mục repo, chạy các lệnh sau trong môi trường PHP 8.2 có OpenSSL. Chỉ tạo mã khi thiết lập lần đầu.

```sh
mkdir -m 700 -p .nhatbean
test -f .nhatbean/password.hash || test -f .nhatbean/activation.txt || openssl rand -hex 24 > .nhatbean/activation.txt
php -S 127.0.0.1:8123 -t public
```

Mở [trang chủ](http://127.0.0.1:8123) và [quản trị](http://127.0.0.1:8123/admin/). Mã trong tệp activation.txt chỉ dùng một lần. Khi đặt mật khẩu thành công, hệ thống xóa tệp này và giữ bản băm trong password.hash.

## Quản trị trên cPanel

Trong File Manager, bật **Settings → Show Hidden Files**. Thư mục riêng `~/.nhatbean` nằm cùng cấp với public_html. Dùng mã một lần trong activation.txt để đặt mật khẩu tại [/admin/](https://nhatbean.cv/admin/). Dùng mật khẩu riêng cho portfolio. Nếu quên, chủ hosting có thể chuyển password.hash ra vị trí riêng an toàn, tạo mã ngẫu nhiên mới tối thiểu 24 ký tự trong activation.txt rồi kích hoạt lại. Không đưa các tệp này vào Git hay thư mục public_html.

Chỉnh chữ và tối đa ba dự án trong các mục tương ứng. Chọn ảnh WebP, JPEG hoặc PNG tối đa 5 MB và 24 megapixel, trong giới hạn PHP trên máy chủ. Ảnh chính nên là PNG hoặc WebP tách nền tỉ lệ 4:5, avatar vuông, ảnh dự án nằm ngang. Bấm **Lưu thay đổi** để xuất bản. Hãy sao lưu content.json và images trước khi thay đổi lớn. Ảnh tải lên sẽ được gỡ khi thay bằng ảnh khác hoặc khôi phục ảnh gốc.

## Triển khai

Cron trên hosting chạy bản sao riêng của ops/deploy.sh mỗi hai phút. Script lấy nhánh main từ GitHub bằng HTTPS, kiểm tra PHP, chỉ chép nội dung public/ và lưu SHA vào ~/.nhatbean/deployed. Trang chỉ tự cập nhật sau khi push lên main. Dữ liệu đã lưu trong trang quản trị ưu tiên hơn nội dung mặc định tại public/content.php.

```sh
*/2 * * * * cd "$HOME/.nhatbean" && /bin/bash deploy.sh > deploy.log 2>&1
```

Khi thay đổi chính script deploy, cập nhật cả bản sao riêng trong hosting. Chỉ trao quyền ghi main cho người có quyền xuất bản website. Kiểm tra deploy.log nếu website chưa cập nhật. Để quay lại một phiên bản, dùng git revert rồi đẩy commit mới lên main.

## Kiểm tra

- Chạy kiểm tra cú pháp PHP và JavaScript trước khi push.
- Kiểm tra điều hướng, mở ảnh, chuyển dự án bằng nút, bàn phím và cảm ứng, sao chép email.
- Kiểm tra ở 390 px và trên máy tính, cả với tùy chọn giảm chuyển động.
- Thử kích hoạt, đăng nhập, thay nội dung và ảnh, đăng xuất rồi khôi phục trên bản cục bộ.

Ảnh minh họa được tạo riêng cho portfolio. Giấy phép Geist, Anton, Caveat và Phosphor ở public/assets/licenses.txt. [Giấy phép GSAP](https://gsap.com/standard-license/).
