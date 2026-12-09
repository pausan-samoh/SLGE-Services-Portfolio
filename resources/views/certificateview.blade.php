@extends('layouts.components')
@section('title', 'Certificate Preview')
@section('content')

<style>
    /* นำเข้าฟอนต์ K2D ถ้ายังไม่ได้นำเข้าที่ Layout หลัก */
    @import url('https://fonts.googleapis.com/css2?family=K2D:wght@500;700&display=swap');

    .certificate-wrapper {
        position: relative;
        width: 100%;
        max-width: 850px;
        margin: 0 auto;
        border-radius: 12px;
        box-shadow: 0 10px 30px -5px rgba(0, 0, 0, 0.15);
        background-color: #ffffff;
        overflow: hidden;
        border: 1px solid #e5e7eb;
    }

    .certificate-wrapper img {
        width: 100%;
        height: auto;
        display: block;
    }

    .cert-name {
        font-family: "K2D", sans-serif;
        position: absolute;
        top: 45%; /* ปรับเปอร์เซ็นต์นี้ขึ้นลงตามตำแหน่งบรรทัดชื่อในรูป */
        left: 50%;
        transform: translate(-50%, -50%);
        margin: 0;
        text-align: center;
        font-weight: 700;
        color: #000000;
        white-space: nowrap;
        /* ใช้ clamp() เพื่อให้ตัวหนังสือย่อ-ขยายตามขนาดหน้าจออัตโนมัติ */
        /* ขั้นต่ำ 16px, ยืดหยุ่นตามความกว้าง 4.5vw, สูงสุด 50px */
        font-size: clamp(1rem, 4.5vw, 50px); 
    }
</style>

<div class="container mx-auto px-4 py-10 min-h-[80vh] flex flex-col items-center justify-center">
    
    <!-- Card Container -->
    <div class="bg-white rounded-3xl shadow-xl border border-gray-100 p-6 md:p-10 w-full max-w-5xl text-center">
        
        <!-- Header Section -->
        <div class="mb-8">
            <div class="inline-flex items-center justify-center w-16 h-16 bg-teal-50 text-[#006664] rounded-full mb-4 shadow-inner">
                <i class="fas fa-medal text-3xl"></i>
            </div>
            <h2 class="text-3xl font-extrabold text-gray-800 tracking-tight">Certificate Preview</h2>
            <p class="text-gray-500 mt-2 font-medium">Please review your certificate before downloading.</p>
        </div>

        <!-- Certificate Preview Area (รองรับ Mobile แล้ว) -->
        <div class="certificate-wrapper mb-10 group">
            @if ($imagePath)
                <img src="{{ asset($imagePath) }}" alt="Certificate Template">
            @endif
            <p class="cert-name">{{ $certificate->student->firstname_en }} {{ $certificate->student->lastname_en }}</p>
            
            <!-- Overlay Effect (แสดงตอนนำเมาส์ชี้) -->
            <div class="absolute inset-0 bg-[#006664]/5 opacity-0 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        </div>

        <!-- Action Button -->
        <form action="{{ route('certificate.download', $certificate->id) }}" method="POST" class="flex justify-center">
            @csrf
            <button type="submit" 
                class="flex items-center justify-center gap-3 bg-gradient-to-r mt-8 from-[#006664] to-[#008f8c] hover:from-[#004d4d] hover:to-[#006664] text-white font-bold py-4 px-10 rounded-2xl shadow-lg hover:shadow-teal-500/30 transform hover:-translate-y-1 transition-all duration-300 w-full sm:w-auto">
                <i class="fas fa-download text-xl"></i>
                <span class="text-lg">Download Certificate</span>
            </button>
        </form>

        <div class="mt-6 text-sm text-gray-400">
            <i class="fas fa-info-circle mr-1"></i> If you find any misspelling in your name, please contact the admin.
        </div>
        
    </div>
</div>

@endsection
