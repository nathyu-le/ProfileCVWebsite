<?php
if(!defined('STATE'))exit;

// Earlier saves included all default text, even when only a photo changed.
// Only replace untouched Vietnamese presets, without writing during a page view.
function upgradePublicCopy(array $state): array {
    if(!$state || isset($state['copyVersion']))return $state;
    $oldDefaults=[
        'preview'=>'Minh họa',
        'prev'=>'Trước',
        'next'=>'Tiếp theo',
        'heroAlt'=>'Nhân vật minh họa cầm laptop và điện thoại trong studio xanh dương',
        'hello'=>'Mình là Nhật Huy.',
        'intro'=>'Lập trình viên tại Đà Nẵng. Mình xây dựng website và ứng dụng di động.',
        'action'=>'Xem dự án',
        'place'=>'Đà Nẵng, VN',
        'portraitAlt'=>'Nhật Huy quay lưng trong chiếc áo đen có hoa văn',
        'coffeeAlt'=>'Coder ngồi trước máy tính giữa những cốc cà phê',
        'home'=>'Trang chủ',
        'work'=>'Dự án',
        'about'=>'Về mình',
        'contact'=>'Liên hệ',
        'featured'=>'Dự án chọn lọc',
        'source'=>'Xem mã nguồn',
        'demo'=>'Xem demo',
        'journeyLabel'=>'Kinh nghiệm',
        'processLabel'=>'Cách mình làm việc',
        'shelfLabel'=>'Góc đọc',
        'tracksLabel'=>'Nhạc khi code',
        'cityLabel'=>'Nơi mình sống',
        'tagline'=>'Mình thích viết code từ lớp 8. Giờ mình dùng nó để giải quyết những việc nhỏ mỗi ngày.',
        'bio'=>'Mình là Nhật Huy, còn gọi là Nhat Bean. Mình học Kỹ thuật phần mềm tại VNUK, Đà Nẵng. Khi làm một ứng dụng, mình thích bắt đầu từ một câu hỏi rất cụ thể. Ví dụ, khách đang ngồi ở bàn có thể gọi món bằng mấy lần chạm?',
        'stackLabel'=>'Công nghệ mình dùng',
        'schoolLabel'=>'Học vấn',
        'major'=>'Kỹ thuật phần mềm',
        'sendLabel'=>'Gửi tin nhắn',
        'writeLabel'=>'Gửi mình một lời nhắn',
        'emailHint'=>'Kể mình nghe về dự án của bạn…',
        'invite'=>'Cùng làm dự án nhé?',
        'back'=>'Lên đầu trang',
        'privacy'=>'Quyền riêng tư',
        'privacyText'=>'Trang công khai không sử dụng cookie phân tích. Máy chủ có thể ghi nhật ký truy cập. Trang quản trị dùng cookie phiên để bảo vệ đăng nhập. Khi bạn mở liên kết ngoài, chính sách của trang đích sẽ áp dụng.',
        'terms'=>'Điều khoản',
        'termsText'=>'Ảnh dự án là hình minh họa. Xem giấy phép trong từng kho mã nguồn trước khi sử dụng lại. Vui lòng liên hệ với mình nếu bạn muốn dùng hình ảnh hoặc nội dung trên website này.',
        'missingPage'=>'Trang này không tồn tại.',
        'aboutBack'=>'Quay lại',
        'personLabel'=>'Họ và tên',
        'personHint'=>'Tên của bạn',
        'addressHint'=>'ban@email.com',
        'bodyLabel'=>'Tin nhắn',
        'sending'=>'Đang gửi…',
        'sent'=>'Mình đã nhận được tin nhắn. Cảm ơn bạn!',
        'failed'=>'Chưa xác nhận được tin nhắn. Bạn có thể gửi qua email bên dưới.',
        'incomplete'=>'Bạn kiểm tra lại tên, email và nội dung nhé.',
        'copyLabel'=>'Sao chép email',
        'copied'=>'Đã sao chép email',
        'callAlt'=>'Cầm điện thoại, chỉ về phía biểu mẫu',
        'privacyForm'=>'Khi bạn gửi lời nhắn, trang lưu tên, địa chỉ email và nội dung trong hộp thư riêng, đồng thời gửi thông báo qua email. Hộp thư giữ tối đa 500 tin gần nhất. Trang dùng mã băm từ địa chỉ mạng để giới hạn thư rác.',
        'audioBlocked'=>'Bấm phát để nghe nhạc.',
        'audioError'=>'Không mở được bài nhạc này.',
        'cta1'=>'Quét mã, gọi món tại bàn.',
        'cta2'=>'Đặt xe cho chuyến đi của bạn.',
        'cta3'=>'Thực đơn hôm nay.',
        'desc1'=>'Khách quét mã tại bàn để xem thực đơn, hỏi chatbot về món ăn và gửi đơn thẳng đến nhà hàng.',
        'desc2'=>'Website đặt xe với tính năng tính cước và ước tính giờ đón. Đội điều hành có thể xác minh tài xế, phân chuyến và theo dõi thanh toán.',
        'desc3'=>'Đồ án DevOps trong bốn tuần. Mình xây dựng website để quán ăn quản lý thực đơn và thử nghiệm quy trình triển khai qua từng phiên bản.',
    ];
    foreach($oldDefaults as $field=>$previous){
        if(($state[$field]??null)===$previous)unset($state[$field]);
    }
    foreach($state['projects']??[] as $n=>$item){
        foreach(['cta'=>'cta','description'=>'desc'] as $field=>$prefix){
            foreach([1,2,3] as $id){
                $key=$prefix.$id;
                if(($item[$field]??null)===$oldDefaults[$key]){
                    $state['projects'][$n][$field]=LEGACY[$key][1];
                }
            }
        }
    }
    $presets=[
        'journey'=>[
            'title'=>[
                'Kỹ thuật phần mềm'=>'Software Engineering',
            ],
            'detail'=>[
                'VNUK · Đà Nẵng'=>'VNUK · Da Nang',
                'Gọi món tại bàn · PHP & AI'=>'Tableside ordering · PHP & AI',
                'Đặt xe · REST API'=>'Ride booking · REST API',
                'Đồ án DevOps · MariaDB'=>'DevOps project · MariaDB',
            ],
        ],
        'process'=>[
            'title'=>[
                'Hiểu vấn đề'=>'Understand the problem',
                'Phác thảo luồng'=>'Map the flow',
                'Viết code'=>'Build a feature',
                'Thử và cải tiến'=>'Test and refine',
            ],
            'detail'=>[
                'Mình bắt đầu bằng một câu hỏi. Người dùng đang muốn làm gì, và họ vướng ở đâu?'=>'I start with two questions. What is the person trying to do? Where do they get stuck?',
                'Mình vẽ đường đi từ lần chạm đầu tiên đến lúc hoàn tất, rồi bỏ những bước thừa.'=>'I sketch the path from the first tap to the final step, then cut anything unnecessary.',
                'Mình làm một tính năng nhỏ chạy được từ giao diện đến dữ liệu, rồi mới mở rộng.'=>'I get one small feature working from the interface to the database before I build the next one.',
                'Mình thử trên điện thoại, quan sát cách mọi người sử dụng và sửa những chỗ khiến họ chần chừ.'=>'I test on a phone, watch how people use the app and fix the parts that make them hesitate.',
            ],
        ],
        'tracks'=>[
            'title'=>[
                'Mây qua sông Hàn'=>'Han River Clouds',
            ],
        ],
    ];
    foreach($presets as $group=>$fields){
        foreach($state['aboutSettings'][$group]??[] as $n=>$item){
            if($group==='tracks' && ($item['type']??'')!=='studio')continue;
            foreach($fields as $field=>$translations){
                $value=$item[$field]??'';
                if(isset($translations[$value]))$state['aboutSettings'][$group][$n][$field]=$translations[$value];
            }
        }
    }
    return $state;
}
