<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.3 คำนวณค่าไฟฟ้า</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* เปลี่ยนจาก Orange Gradient เป็น Pink Pastel Gradient */
        .bg-pink-gradient { background: linear-gradient(135deg, #ffb3c1 0%, #ff8fa3 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb3c1] text-white py-4 px-10 flex justify-between items-center shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-[#ff758f] p-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
            <span class="text-xl font-bold uppercase">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-8 text-sm">
            <a href="index.php " class="hover:text-[#ff4d6d] transition text-white">คำอธิบาย</a>
            <a href="index.php" class="text-[#ff4d6d] border-b-2 border-[#ff4d6d] pb-1 font-medium">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex-grow flex items-center justify-center p-6">
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden max-w-5xl w-full flex flex-col md:flex-row border border-[#ffccd5]">
            
            <div class="flex-1 p-10 lg:p-14">
                <h2 class="text-3xl font-bold text-[#c9184a] mb-8 border-l-4 border-[#ff758f] pl-4">1.3 คำนวณค่าไฟฟ้า</h2>
                
                <div class="space-y-6">
                    <div>
                        <label class="block text-gray-600 mb-2 font-medium">จำนวนหน่วยไฟฟ้า</label>
                        <input type="number" id="units" placeholder="กรอกจำนวนหน่วยไฟฟ้า" class="w-full border-2 border-[#ffccd5] rounded-xl p-4 outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-2 font-medium">ประเภทผู้ใช้ไฟฟ้า</label>
                        <select id="userType" class="w-full border-2 border-[#ffccd5] rounded-xl p-4 outline-none focus:border-[#ff758f] bg-[#fffafb] cursor-pointer appearance-none">
                            <option value="home">บ้านอยู่อาศัย</option>
                            <option value="business">ร้านค้า/ธุรกิจ</option>
                        </select>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <button onclick="calculateElectric()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white font-bold py-4 rounded-xl shadow-lg shadow-pink-100 transition-all active:scale-95">
                            คำนวณค่าไฟ
                        </button>
                        <button onclick="clearForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] font-bold py-4 rounded-xl transition-all">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-8 p-6 bg-[#fff5f6] rounded-2xl border-2 border-dashed border-[#ffb3c1] hidden">
                        <p class="text-sm text-[#ff758f] mb-1 font-medium">ยอดรวมค่าไฟฟ้าที่ต้องชำระ</p>
                        <p id="totalPrice" class="text-4xl font-bold text-[#c9184a]"></p>
                    </div>
                </div>
            </div>

            <div class="flex-1 bg-pink-gradient p-10 lg:p-14 text-white flex flex-col justify-center">
                <h3 class="text-2xl font-bold mb-8 border-b border-white/40 pb-2 flex items-center gap-2">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    เงื่อนไขการคำนวณค่าไฟ
                </h3>
                
                <div class="space-y-8 text-sm leading-relaxed">
                    <section>
                        <h4 class="font-bold text-lg mb-3 flex items-center gap-2">🌸 <span>บ้านอยู่อาศัย</span></h4>
                        <ul class="space-y-1 opacity-95 ml-6 list-disc">
                            <li>0 - 100 หน่วย: 3 บาท/หน่วย</li>
                            <li>101 - 200 หน่วย: 4 บาท/หน่วย</li>
                            <li>มากกว่า 200 หน่วย: 5 บาท/หน่วย</li>
                        </ul>
                    </section>

                    <section>
                        <h4 class="font-bold text-lg mb-3 flex items-center gap-2">🌸 <span>ร้านค้า/ธุรกิจ</span></h4>
                        <ul class="space-y-1 opacity-95 ml-6 list-disc">
                            <li>0 - 100 หน่วย: 4 บาท/หน่วย</li>
                            <li>101 - 200 หน่วย: 5 บาท/หน่วย</li>
                            <li>มากกว่า 200 หน่วย: 6 บาท/หน่วย</li>
                        </ul>
                    </section>
                </div>
            </div>
        </div>
    </div>

    <footer class="bg-[#ffb3c1] text-white py-4 text-center text-sm">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ลักขิกา
    </footer>

    <script>
        function calculateElectric() {
            const units = parseFloat(document.getElementById('units').value);
            const userType = document.getElementById('userType').value;
            const resultDiv = document.getElementById('result');
            const totalPriceP = document.getElementById('totalPrice');

            if (isNaN(units) || units < 0) {
                alert("กรุณากรอกจำนวนหน่วยไฟฟ้าให้ถูกต้อง");
                return;
            }

            let total = 0;

            if (userType === 'home') {
                if (units <= 100) total = units * 3;
                else if (units <= 200) total = units * 4;
                else total = units * 5;
            } else { // business
                if (units <= 100) total = units * 4;
                else if (units <= 200) total = units * 5;
                else total = units * 6;
            }

            resultDiv.classList.remove('hidden');
            totalPriceP.innerText = total.toLocaleString() + " บาท";
        }

        function clearForm() {
            document.getElementById('units').value = '';
            document.getElementById('userType').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>