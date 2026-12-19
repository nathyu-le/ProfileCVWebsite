# Nhat Bean

Portfolio tiếng Anh với trang quản trị tiếng Việt tại [nhatbean.cv](https://nhatbean.cv/), chạy PHP 8.2 và JavaScript thuần. GSAP 3.15.1 và ScrollTrigger chạy từ thư mục assets. Không cần Node hay cơ sở dữ liệu khi chạy.

## Chọn giao diện

- [V1 · Chân dung](https://nhatbean.cv/?theme=v1) giữ giao diện cuộn, ảnh quay lưng và bố cục bento. Tag Git `v1` lưu mã trước khi thêm bộ chọn.
- [V2 · Blue Studio](https://nhatbean.cv/?theme=v2) mở dự án trong màn hình laptop. Cuộn xuống, vuốt lên hoặc chọn Dự án. Chuyển dự án bằng các nút, phím mũi tên, cuộn hoặc vuốt. Bấm ảnh trên laptop hoặc liên kết cạnh ảnh để mở demo hoặc mã nguồn đã chọn. Cuộn qua dự án cuối để mở phần [liên hệ](https://nhatbean.cv/?theme=v2#contact). Chọn project.json để xem thông tin kỹ thuật. Dùng Esc hoặc logo để quay lại. Thẻ đeo mở phần giới thiệu. Hiệu ứng âm thanh tự bật khi trình duyệt cho phép phát âm thanh.
- **V3 · Creative Developer** tại `/?theme=v3` có nhân vật tương tác, hiệu ứng chữ khi cuộn và bộ lọc dự án theo công nghệ. Bấm nhân vật để chào, bật **Sound** nếu muốn nghe âm thanh. Dùng phím mũi tên khi chọn bộ thẻ, bấm thẻ bên cạnh hoặc vuốt ngang. Bấm ảnh để mở **Playground**, chỉnh bố cục, kích thước ảnh, màu và bo góc của thẻ rồi sao chép CSS. Các thay đổi thử nghiệm biến mất khi đóng cửa sổ. Thẻ và Playground chỉ công khai đường dẫn đã chọn trong **Nút hiển thị**.
- Tại **Quản trị → Giao diện**, chọn thẻ rồi **Lưu thay đổi** để công khai lựa chọn. Các URL có `?theme=` chỉ hiển thị bản xem trước với nội dung đã lưu, không ghi cấu hình và không được lập chỉ mục.
- V2 là mặc định khi dữ liệu cũ chưa có trường theme. Ba phiên bản đọc chung thông tin và danh sách dự án. Nhãn của thẻ và dự án nằm trong hai mục tương ứng. Trước khi quay lại mã gốc bằng Git, hãy sao lưu dữ liệu của bạn. Để đổi giao diện chỉ cần dùng trang quản trị.

V2 dùng ảnh chibi và góc làm việc riêng trong **Trang chủ**. Hãy dùng PNG hoặc WebP trong suốt 3:2, giữ nguyên khoảng trống hai bên từ ảnh mẫu. Đặt laptop trong khoảng 55–74% chiều rộng và 56–72% chiều cao tính từ góc trên trái để giữ đúng điểm bắt đầu video. Bấm điện thoại để mở liên hệ, thẻ DEV để mở hồ sơ. Phiên bản cũ lưu trong tag `v2-laptop-dive`.

Video, ảnh và font được phục vụ từ chính hosting. Chạy `python tools/render.py --close` để dựng lại video gập máy 66 khung hình. Tệp `tools/flight.html` dựng mô hình laptop, `python tools/render.py` tạo lại 96 khung hình, clip MP4 và ảnh cuối nếu cần sửa chuyển động. Công cụ dựng cần Chromium, Playwright cho Python và FFmpeg. Hosting chỉ cần các tệp có sẵn trong public. Khi video không phát được, GSAP chuyển thẳng tới màn hình dự án. Nếu hệ thống yêu cầu giảm chuyển động, trang bỏ qua hiệu ứng. Xem giấy phép phông chữ tại public/studio/licenses.txt.

## Lễ hội

Mở **Quản trị → Lễ hội** và chọn mẫu. Thử [Noel](https://nhatbean.cv/?theme=v3&holiday=noel), [hoa đào](https://nhatbean.cv/?theme=v3&holiday=tet) hoặc [pháo giấy](https://nhatbean.cv/?theme=v3&holiday=party) bằng liên kết riêng. Các liên kết này luôn dùng mẫu gốc, không ghi dữ liệu và không phụ thuộc lịch.

- Mỗi lần chọn mẫu sẽ thêm một bộ đang tắt. Có thể lưu tối đa 10 bộ. Chọn tên bộ để chỉnh, bật **Bật bộ này** và **Lưu thay đổi** để áp dụng cho cả ba phiên bản. Đổi nền thử chỉ thay khung xem trước trong Admin.
- Để trống cả hai ngày nếu muốn hiển thị liên tục. Nếu đặt lịch, trang kiểm tra khi tải theo múi giờ ở Trang chủ, tính cả ngày đầu và ngày cuối. Không thể bật hai bộ trùng ngày.
- Chỉnh hạt rơi, gió, mật độ, kích thước và đèn. Ảnh PNG, JPEG hoặc WebP tải lên thay thế mẫu trái, phải hoặc hạt rơi. Chọn **Gỡ ảnh** để dùng lại mẫu ở vị trí đó.
- Tắt rồi lưu để giữ cấu hình. **Xoá bộ** rồi lưu sẽ xoá cấu hình và ảnh riêng của bộ. Trang không tải lớp trang trí khi không có bộ đang chạy. Trình duyệt yêu cầu giảm chuyển động hiển thị trang trí tĩnh.
- Phần hiển thị và trình chỉnh sửa nằm trong `public/holidays/`. Các giao diện chỉ có điểm gọi ở cuối trang. Dữ liệu được lưu trong `holidays` của tệp nội dung riêng và dùng chung cơ chế lưu ảnh của Admin.

## Chỉnh V3

Ở **Creative Developer · V3** trong trang quản trị, thay tiêu đề hai dòng, lời chào, nút liên hệ và hai ảnh minh họa. Chọn ảnh vuông WebP hoặc PNG tách nền với phần thân chạm cạnh dưới. Ảnh chính mặc định có lớp mắt SVG riêng. Khi tải ảnh khác, trang tự tắt lớp này. Chọn **Dùng ảnh mặc định** để bật lại.

Phím nổi `</>` và công tắc **Code mode** bật chế độ nền xanh đậm trên toàn bộ V3, kể cả Playground và các hộp thoại. Nút `>_` trên thanh điều hướng hoặc trong menu điện thoại bật tắt chế độ này ở bất kỳ mục nào. Lựa chọn được nhớ trong tab hiện tại. Cả hai ảnh nhân vật chuyển thành tranh ký tự ngay trong trình duyệt. Di chuột hoặc chạm để xem ảnh gốc qua vùng tròn. Phím ↵ trên màn hình đưa khách đến dự án hoặc liên hệ khi chưa có dự án. **Xem trang** trong quản trị mở bản xem thử của giao diện đã chọn với dữ liệu đã lưu.

V3 lấy tên và lời giới thiệu ở **Trang chủ**, câu chuyện ở **Chân dung · V1**, tiểu sử và quy trình ở **Về mình**. Trong **Dự án**, ngăn cách tên công nghệ bằng dấu `·` để tạo bộ lọc riêng. Form dùng chung hộp thư với V2. Âm thanh mặc định tắt. Trình duyệt có tùy chọn giảm chuyển động sẽ hiển thị chữ và ảnh tĩnh.

## Về mình trên V2

Mở [Về mình](https://nhatbean.cv/?theme=v2#about) bằng nút trên thanh điều hướng hoặc thẻ DEV. Nút tạm dừng trên cùng điều khiển chuyển động độc lập với nhạc. Trang tôn trọng tùy chọn giảm chuyển động của thiết bị.

- Trong **Về mình**, thêm, sửa, sắp xếp hoặc xóa các mốc kinh nghiệm, bước làm việc và tài liệu. Để trống một danh sách để ẩn thẻ. Thời gian chuyển bước từ 3 đến 60 giây.
- **Trang chủ** quản lý lời chào chung, tên, vai trò, thành phố, múi giờ, thanh điều hướng và cảnh đầu. **Về mình** quản lý tiểu sử, nhãn thẻ, ảnh, bản đồ và nội dung hồ sơ. **Công nghệ** quản lý từng logo, màu sắc và chữ viết tắt.
- Trong **Nhạc**, chọn nguồn nhạc cho từng bài, đổi thứ tự và bật hoặc tắt tự phát.
- Bài đầu tiên sẽ phát khi mở hồ sơ nếu bật tự phát và trình duyệt cho phép. Khi mở bằng đường dẫn trực tiếp, có thể cần bấm phát. Đóng hồ sơ sẽ dừng nhạc. Bản có sẵn là *Han River Clouds* (72 giây).
- Dán liên kết HTTPS tới một video YouTube cho phép nhúng hoặc chọn MP3 được phép sử dụng. Video dùng trình phát YouTube chính thức ở chế độ tăng cường quyền riêng tư, chỉ tải khi chọn bài đó. MP3 tự chuyển khi kết thúc. Với YouTube, dùng nút chuyển bài bên dưới video.
- Tệp MP3 tối đa 24 MB, đồng thời chịu giới hạn PHP ghi trong quản trị. Cần phần mở rộng PHP Fileinfo để kiểm tra âm thanh. Tệp đã tải nằm ở `~/.nhatbean/music` và phát công khai qua `/music.php`. Sao lưu thư mục này cùng dữ liệu quản trị. Khi xóa hoặc thay bài rồi lưu, tệp cũ được gỡ.

## Chỉnh website

Trong [quản trị](https://nhatbean.cv/admin/), chọn mục ở thanh bên hoặc bấm **Danh mục** trên điện thoại. Ô tìm kiếm hỗ trợ tiếng Việt không dấu. Có thể sửa nhiều mục trước khi **Lưu thay đổi**. Nút **Xem trang** mở bản đã lưu. Cả ba phiên bản dùng tiếng Anh mặc định. Nội dung bạn nhập sẽ hiển thị nguyên văn trên trang công khai.

- **Giao diện** quản lý phiên bản, màu sắc, logo, icon tab, ảnh chia sẻ và trang 404.
- **Thẻ DEV** cho phép nhập tên, địa điểm và vai trò riêng. Để trống để kế thừa thông tin chung. Tại đây có thể đổi ảnh, kiểu chuyển và tốc độ khi bấm thẻ.
- **Thư viện biểu tượng** có biểu tượng Phosphor và Simple Icons. Có thể tải ảnh PNG, JPEG, WebP và dùng lại ở nhiều nơi. Xóa biểu tượng tự tải sẽ trả những vị trí dùng nó về mặc định. Giấy phép kèm trong `public/assets/library-license.txt` và `public/assets/brands-license.txt`.
- **Mạng xã hội** quản lý nút liên hệ cho cả ba phiên bản. Dùng HTTPS, `mailto:` hoặc `tel:`. Nút liên kết trên thanh điều hướng V2 chỉnh riêng ở **Trang chủ**.
- **Cảnh máy tính** hỗ trợ thay MP4 cho hai chuyển cảnh và ảnh laptop. Dùng video H.264 đúng khung mẫu. Tệp tải lên dùng chung thư mục riêng `~/.nhatbean/music` với nhạc và phát công khai qua `/music.php`.
- **Liên hệ** quản lý nhãn, thông báo của biểu mẫu và ảnh chibi. **Hộp thư** hiển thị các tin đã nhận. **Tài khoản** cho phép đổi mật khẩu.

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

Trong **Dự án**, bấm **+ Thêm dự án** rồi điền tên, mô tả, ảnh bìa và liên kết HTTPS. Mỗi dự án lưu hai đường dẫn riêng. Mục **Nút hiển thị** quyết định liên kết công khai. Dự án mới mặc định mở demo. Ba dự án từ phiên bản trước được chuyển tự động với liên kết mã nguồn hiện có. Dùng **Lên**, **Xuống** và **Xóa dự án** để sửa danh sách trước khi lưu. Có thể để danh sách trống. Không có giới hạn số dự án trong mã ứng dụng. Giới hạn dung lượng và số ảnh của PHP áp dụng cho mỗi lần lưu.

Trong **Liên hệ**, trường email vừa hiển thị công khai vừa nhận thông báo từ form V2 và V3. Tin được lưu vào `~/.nhatbean/inbox.json` trước khi PHP gọi `mail()`. Hộp thư trong admin hiển thị tối đa 500 tin gần nhất. Trạng thái chuyển đến máy chủ email không xác nhận việc vào hộp thư đến. Người gửi thông báo là `portfolio@nhatbean.cv`, địa chỉ trả lời là email khách nhập. Form giới hạn 4 tin cho mỗi địa chỉ mạng và 60 tin toàn trang mỗi 15 phút. Ảnh **V2 · Chibi liên hệ** nên dùng ảnh trong suốt tỷ lệ 2:3.

Chọn ảnh WebP, JPEG hoặc PNG tối đa 5 MB và 24 megapixel, trong giới hạn PHP trên máy chủ. Ảnh chính nên là PNG hoặc WebP tách nền tỉ lệ 4:5, avatar vuông, ảnh dự án nằm ngang. Bấm **Lưu thay đổi** để xuất bản. Hãy sao lưu content.json và images trước khi thay đổi lớn. Ảnh tải lên sẽ được gỡ khi thay bằng ảnh khác hoặc khôi phục ảnh gốc.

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
