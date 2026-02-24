<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.4 คำนวณค่าแรงพนักงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* เปลี่ยนเป็น Gradient ชมพูพาสเทลตามสไตล์ที่ตกลงกันไว้ */
        .bg-pink-gradient { background: linear-gradient(135deg, #ffb3c1 0%, #ff8fa3 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb3c1] text-white py-4 px-10 flex justify-between items-center shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-[#ff758f] p-1.5 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-tight">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm">
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">คำอธิบาย</a>
            <a href="index.php" class="text-[#ff4d6d] font-bold border-b-2 border-[#ff4d6d] pb-1">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-[2rem] shadow-2xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-[#ffccd5]">
            
            <div class="flex-1 p-10 lg:p-16">
                <h2 class="text-3xl font-bold text-[#c9184a] mb-10 border-l-4 border-[#ff758f] pl-4">1.4 คำนวณค่าแรงพนักงาน</h2>
                
                <div class="space-y-8">
                    <div>
                        <label class="block text-gray-700 mb-2 font-medium">จำนวนชั่วโมงทำงาน</label>
                        <input type="number" id="hours" placeholder="กรอกจำนวนชั่วโมงทำงาน" class="w-full border-2 border-[#ffccd5] rounded-xl p-4 outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2 font-medium">ประเภทงาน</label>
                        <select id="jobType" class="w-full border-2 border-[#ffccd5] rounded-xl p-4 outline-none focus:border-[#ff758f] bg-[#fffafb] cursor-pointer appearance-none">
                            <option value="50">งานทั่วไป</option>
                            <option value="100">งานพิเศษ</option>
                            <option value="150">งานเร่งด่วน</option>
                        </select>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-4 pt-6">
                        <button onclick="calculateWage()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white font-bold py-4 rounded-xl shadow-lg shadow-pink-100 transition-all active:scale-95">
                            คำนวณค่าแรง
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] font-bold py-4 rounded-xl transition-all">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-8 p-6 bg-[#fff5f6] rounded-2xl border-2 border-dashed border-[#ffb3c1] hidden animate-fade-in">
                        <p class="text-sm text-[#ff758f] mb-1 font-medium">รายได้สุทธิที่พนักงานจะได้รับ</p>
                        <p id="totalWage" class="text-4xl font-bold text-[#c9184a]"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pink-gradient p-10 lg:p-16 text-white flex flex-col justify-center">
                <h3 class="text-2xl font-bold mb-10 text-center uppercase tracking-widest border-b border-white/30 pb-4 text-white">เงื่อนไขการคำนวณ</h3>
                
                <ul class="space-y-6 text-lg">
                    <li class="flex items-start gap-3">
                        <span class="bg-white/30 px-2 rounded font-bold">🌸</span>
                        <span>**งานทั่วไป**: ชั่วโมงละ 50 บาท</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="bg-white/30 px-2 rounded font-bold">🌸</span>
                        <span>**งานพิเศษ**: ชั่วโมงละ 100 บาท</span>
                    </li>
                    <li class="flex items-start gap-3">
                        <span class="bg-white/30 px-2 rounded font-bold">🌸</span>
                        <span>**งานเร่งด่วน**: ชั่วโมงละ 150 บาท</span>
                    </li>
                    <li class="mt-8 bg-white/20 p-5 rounded-2xl border border-white/20 italic backdrop-blur-sm">
                        <p class="text-sm leading-relaxed">
                            ✨ ชั่วโมงที่เกิน 8 ชั่วโมง คิดค่า OT ให้เป็น 1.5 เท่าของเรตประเภทงานนั้นๆ
                        </p>
                    </li>
                </ul>
            </div>
        </div>
    </main>

    <footer class="bg-[#ffb3c1] text-white py-6 text-center text-sm border-t border-white/10">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ลักขิกา
    </footer>

    <script>
        function calculateWage() {
            const hours = parseFloat(document.getElementById('hours').value);
            const rate = parseFloat(document.getElementById('jobType').value);
            const resultDiv = document.getElementById('result');
            const totalWageP = document.getElementById('totalWage');

            if (isNaN(hours) || hours <= 0) {
                alert("กรุณากรอกจำนวนชั่วโมงทำงานให้ถูกต้อง");
                return;
            }

            let total = 0;
            if (hours <= 8) {
                total = hours * rate;
            } else {
                const normalHours = 8;
                const otHours = hours - 8;
                total = (normalHours * rate) + (otHours * rate * 1.5);
            }

            resultDiv.classList.remove('hidden');
            totalWageP.innerText = total.toLocaleString() + " บาท";
        }

        function clearForm() {
            document.getElementById('hours').value = '';
            document.getElementById('jobType').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>