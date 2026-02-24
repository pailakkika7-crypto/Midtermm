<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.1 คำนวณเงินเดือนพนักงาน</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; }
    </style>
</head>
<body class="bg-[#fff0f3] min-h-screen">

    <nav class="bg-[#ffb3c1] text-white p-4 flex justify-between items-center px-10 shadow-md">
        <div class="flex items-center gap-2">
            <div class="bg-[#ff8fa3] p-1 rounded">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4" />
                </svg>
            </div>
             <a href="index.php" class="hover:text-[#ff4d6d]">สอยกลางภาค</a>
        </div>
        <div class="flex gap-6 text-sm">
            <a href="index.php" class="hover:text-[#ff4d6d]">คำอธิบาย</a>
            <a href="index.php" class="hover:text-[#ff4d6d]">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="index.php" class="hover:text-[#ff4d6d]">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <div class="flex justify-center items-center mt-20 px-4">
        <div class="flex flex-col md:flex-row bg-white rounded-3xl shadow-xl overflow-hidden max-w-4xl w-full border border-[#ffccd5]">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a]">1.1 คำนวณเงินเดือนพนักงาน</h2>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-600 mb-1">ชื่อพนักงาน</label>
                        <input type="text" id="name" placeholder="กรอกชื่อพนักงาน" class="w-full border border-[#ffccd5] rounded-lg p-2 focus:ring-2 focus:ring-[#ffb3c1] outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-1">จำนวนชั่วโมงทำงาน</label>
                        <input type="number" id="hours" placeholder="เช่น 170" class="w-full border border-[#ffccd5] rounded-lg p-2 focus:ring-2 focus:ring-[#ffb3c1] outline-none">
                    </div>

                    <div>
                        <label class="block text-gray-600 mb-1">ตำแหน่งพนักงาน</label>
                        <select id="position" class="w-full border border-[#ffccd5] rounded-lg p-2 focus:ring-2 focus:ring-[#ffb3c1] outline-none bg-white">
                            <option value="100">ปฏิบัติการ</option>
                            <option value="200">หัวหน้างาน</option>
                            <option value="300">ผู้จัดการ</option>
                        </select>
                    </div>

                    <div class="flex gap-4 mt-8">
                        <button onclick="calculateSalary()" class="bg-[#ff758f] hover:bg-[#ff4d6d] text-white font-bold py-2 px-6 rounded-lg transition duration-200 shadow-sm">
                            คำนวณเงินเดือน
                        </button>
                        <button onclick="clearForm()" class="bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] font-bold py-2 px-6 rounded-lg transition duration-200">
                            เคลียร์ผลลัพธ์
                        </button>
                    </div>

                    <div id="result" class="mt-6 p-4 bg-[#fff5f6] rounded-lg border-l-4 border-[#ff758f] hidden">
                        </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-[#ffb3c1] to-[#ff8fa3] p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-3xl font-bold mb-6 text-center">โปรแกรมคำนวณเงินเดือน</h2>
                <p class="mb-4 text-sm leading-relaxed opacity-90">
                    ให้เขียนโปรแกรมที่รับค่าชื่อพนักงาน (name) จำนวนชั่วโมงทำงาน (hours) จากช่อง input และตำแหน่งพนักงาน (position) จาก dropdown โดยมีเงื่อนไขดังนี้
                </p>
                <ul class="space-y-2 text-sm">
                    <li class="flex items-start">
                        <span class="mr-2">🌸</span> พนักงานระดับปฏิบัติการ: ชั่วโมงละ 100 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">🌸</span> พนักงานระดับหัวหน้างาน: ชั่วโมงละ 200 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">🌸</span> พนักงานระดับผู้จัดการ: ชั่วโมงละ 300 บาท
                    </li>
                    <li class="flex items-start">
                        <span class="mr-2">✨</span> ถ้าชั่วโมงทำงานเกิน 160 ชั่วโมงใน 1 เดือน ให้เพิ่มเงินพิเศษ 1.5 เท่า สำหรับชั่วโมงที่เกิน
                    </li>
                </ul>
            </div>
        </div>
    </div>

    <script>
        function calculateSalary() {
            const name = document.getElementById('name').value;
            const hours = parseFloat(document.getElementById('hours').value);
            const rate = parseFloat(document.getElementById('position').value);
            const resultDiv = document.getElementById('result');

            if (!name || isNaN(hours)) {
                alert("กรุณากรอกข้อมูลให้ครบถ้วน");
                return;
            }

            let totalSalary = 0;
            let overtimeHours = 0;

            if (hours <= 160) {
                totalSalary = hours * rate;
            } else {
                overtimeHours = hours - 160;
                totalSalary = (160 * rate) + (overtimeHours * rate * 1.5);
            }

            resultDiv.classList.remove('hidden');
            resultDiv.innerHTML = `
                <p class="font-bold text-[#c9184a]">คุณ ${name}</p>
                <p class="text-sm">เงินเดือนสุทธิ: <span class="text-xl text-[#ff4d6d] font-bold">${totalSalary.toLocaleString()}</span> บาท</p>
                ${overtimeHours > 0 ? `<p class="text-xs text-[#ff758f] mt-1">(รวมค่าล่วงเวลา ${overtimeHours} ชม. แล้ว)</p>` : ''}
            `;
        }

        function clearForm() {
            document.getElementById('name').value = '';
            document.getElementById('hours').value = '';
            document.getElementById('position').selectedIndex = 0;
            document.getElementById('result').classList.add('hidden');
        }
    </script>
</body>
</html>