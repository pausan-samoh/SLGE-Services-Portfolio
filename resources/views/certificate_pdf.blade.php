<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Certificate</title>
    <style>
        @font-face {
            font-family: 'K2D';
            font-style: normal;
            font-weight: 500;
            src: url("{{ public_path('fonts/K2D-Medium.ttf') }}") format('truetype');
        }

        @page {
            margin: 0px;
            size: A4 landscape;
        }

        body {
            margin: 0;
            padding: 0;
            position: relative;
        }

        .certificate-container {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .certificate-bg {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            top: 0;
            left: 0;
        }

        .certificate-bg::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.5);
        }

        .name {
            font-family: 'K2D';
            font-weight: 500 !important;
            font-style: normal;
            position: absolute;
            top: 44%;
            left: 50%;
            transform: translate(-50%, -50%);
            color: #000000;
            white-space: nowrap;
            /* เพิ่ม 2 บรรทัดนี้เพื่อความปลอดภัย ไม่ให้ชื่อทะลุขอบกระดาษแน่ๆ */
            width: 90%; 
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="certificate-container">
        @if ($imageSource)
            <img class="certificate-bg" src="{{ $imageSource }}" alt="Certificate Background">
        @endif
        
        @php
            $fullName = $certificate->student->firstname_en . ' ' . $certificate->student->lastname_en;
            $nameLength = mb_strlen($fullName);
            
            // ตั้งค่าขนาดฟอนต์เริ่มต้น (px)
            $fontSize = 70; 
            
            // ถ้าชื่อยาวกว่า 22 ตัวอักษร ให้เริ่มลดขนาดฟอนต์ลง
            if ($nameLength > 22) {
                // ลดขนาดลง 1.8px ทุกๆ 1 ตัวอักษรที่เกินมา (สามารถปรับตัวเลข 1.8 เพื่อให้หดเร็วหรือช้าลงได้)
                $fontSize = 70 - (($nameLength - 22) * 1.8);
            }
            
            // บังคับขนาดฟอนต์ขั้นต่ำ ไม่ให้เล็กเกินไปจนอ่านไม่ออก (เซ็ตไว้ที่ 35px)
            $fontSize = max(35, $fontSize);
        @endphp

        <div class="name" style="font-size: {{ $fontSize }}px;">
            {{ $fullName }}
        </div>
    </div>
</body>
</html>
