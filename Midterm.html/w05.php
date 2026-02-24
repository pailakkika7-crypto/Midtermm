<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.5 คำนวณค่าบริการอินเทอร์เน็ต</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* Pink Pastel Gradient สำหรับแถบรายละเอียด */
        .bg-pink-gradient { background: linear-gradient(135deg, #ffb3c1 0%, #ff8fa3 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb3c1] text-white py-4 px-10 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-[#ff758f] p-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm">
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">คำอธิบาย</a>
            <a href="index.php" class="text-[#ff4d6d] font-bold border-b-2 border-[#ff4d6d] pb-1">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-[#ffccd5]">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-2xl font-bold text-[#c9184a] mb-8 border-l-4 border-[#ff758f] pl-4">1.5 คำนวณค่าบริการอินเทอร์เน็ต</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-700 mb-2 font-medium">จำนวนชั่วโมงใช้งาน</label>
                        <input type="number" id="hours" placeholder="กรอกจำนวนชั่วโมง" class="w-full border-2 border-[#ffccd5] rounded-xl p-3 outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                    </div>

                    <div>
                        <label class="block text-gray-700 mb-2 font-medium">แพ็กเกจอินเทอร์เน็ต</label>
                        <select id="package" class="w-full border-2 border-[#ffccd5] rounded-xl p-3 outline-none focus:border-[#ff758f] bg-[#fffafb] cursor-pointer appearance-none">
                            <option value="basic">Basic</option>
                            <option value="premium">Premium</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-4">
                        <button onclick="calculateInternet()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white font-bold py-3 rounded-xl shadow-lg shadow-pink-100 transition-all active:scale-95">
                            คำนวณ
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] font-bold py-3 rounded-xl transition-all">
                            ล้างข้อมูล
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-5 bg-[#fff5f6] rounded-2xl border-2 border-dashed border-[#ffb3c1] hidden animate-fade-in">
                        <p class="text-sm text-[#ff758f] font-medium">สรุปค่าบริการทั้งหมด:</p>
                        <p id="totalCharge" class="text-3xl font-bold text-[#c9184a]"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pink-gradient p-10 lg:p-14 text-white flex flex-col justify-center">
                <h3 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">รายละเอียดแพ็กเกจ</h3>
                <p class="text-sm mb-8 text-center opacity-90 leading-relaxed">เลือกแพ็กเกจอินเทอร์เน็ตและกรอกจำนวนชั่วโมงที่ใช้งานเพื่อคำนวณค่าบริการทั้งหมด</p>
                
                <div class="space-y-8 text-sm">
                    <section>
                        <h4 class="font-bold border-b border-white/40 pb-1 mb-3 flex items-center gap-2">🌸 <span>แพ็กเกจ Basic</span></h4>
                        <ul class="space-y-1 opacity-95 ml-6 list-disc">
                            <li>0-20 ชั่วโมง: 10 บาท/ชั่วโมง</li>
                            <li>21-50 ชั่วโมง: 8 บาท/ชั่วโมง</li>
                            <li>มากกว่า 50 ชั่วโมง: 5 บาท/ชั่วโมง</li>
                            <li class="font-bold text-pink-50 italic underline">ค่าบริการคงที่: 100 บาท</li>
                        </ul>
                    </section>

                    <section>
                        <h4 class="font-bold border-b border-white/40 pb-1 mb-3 flex items-center gap-2">🌸 <span>แพ็กเกจ Premium</span></h4>
                        <ul class="space-y-1 opacity-95 ml-6 list-disc">
                            <li>0-20 ชั่วโมง: 15 บาท/ชั่วโมง</li>
                            <li>21-50 ชั่วโมง: 12 บาท/ชั่วโมง</li>
                            <li>มากกว่า 50 ชั่วโมง: 10 บาท/ชั่วโมง</li>
                            <li class="font-bold text-pink-50 italic underline">ค่าบริการคงที่: 200 บาท</li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-[#ffb3c1] text-white py-4 text-center text-xs border-t border-white/10">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ลักขิกา
    </footer>

    <script>
        function calculateInternet() {
            const hours = parseFloat(document.getElementById('hours').value);
            const pkg = document.getElementById('package').value;
            const resultDiv = document.getElementById('result');
            const totalChargeP = document.getElementById('totalCharge');

            if (isNaN(hours) || hours < 0) {
                alert("กรุณากรอกจำนวนชั่วโมงให้ถูกต้อง");
                return;
            }

            let hourlyRate = 0;
            let fixedCharge = 0;

            if (pkg === 'basic') {
                fixedCharge = 100;
                if (hours <= 20) hourlyRate = 10;
                else if (hours <= 50) hourlyRate = 8;
                else hourlyRate = 5;
            } else { // premium
                fixedCharge = 200;
                if (hours <= 20) hourlyRate = 15;
                else if (hours <= 50) hourlyRate = 12;
                else hourlyRate = 10;
            }

            const total = (hours * hourlyRate) + fixedCharge;

            resultDiv.classList.remove('hidden');
            totalChargeP.innerText = total.toLocaleString() + " บาท";
        }

        function clearForm() {
            document.getElementById('hours').value = '';
            document.getElementById('package').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>