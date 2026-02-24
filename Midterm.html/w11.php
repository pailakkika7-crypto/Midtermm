<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.5 สร้างรูปดาวแบบพีระมิด</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        .star-output {
            line-height: 1.2;
            letter-spacing: 0.1em;
            /* ใช้ Font ที่ความกว้างตัวอักษรเท่ากันเพื่อให้พีระมิดไม่เบี้ยว */
            font-family: 'Courier New', Courier, monospace; 
        }
        .bg-pink-gradient { background: linear-gradient(135deg, #ffb3c1 0%, #ff8fa3 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb3c1] text-white p-4 flex justify-between items-center px-10 shadow-lg sticky top-0 z-50">
        <div class="flex items-center gap-2">
            <div class="bg-[#ff758f] p-1 rounded">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="white"><path d="M9.4 16.6L4.8 12l4.6-4.6L8 6l-6 6 6 6 1.4-1.4zm5.2 0l4.6-4.6-4.6-4.6L16 6l6 6-6 6-1.4-1.4z"/></svg>
            </div>
            <span class="text-xl font-bold uppercase tracking-wider">สอบกลางภาค</span>
        </div>
        <div class="hidden md:flex gap-6 items-center">
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">คำอธิบาย</a>
            <a href="index.php" class="text-[#ff4d6d] font-bold border-b-2 border-[#ff4d6d] pb-1">การเขียนโปรแกรมแบบมีเงื่อนไข ▾</a>
            <a href="index.php" class="hover:text-[#ff4d6d] transition text-white">เขียนโปรแกรมวนซ้ำ ▾</a>
        </div>
    </nav>

    <main class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl shadow-2xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[420px] border border-[#ffccd5]">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a] border-l-4 border-[#ff758f] pl-4">2.5 สร้างรูปดาวแบบพีระมิด</h2>
                <div class="mb-6">
                    <label class="block text-gray-600 mb-2 font-medium">กรอกจำนวนแถว (n)</label>
                    <input type="number" id="rowInput" placeholder="กรอกค่า n" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>
                <div class="flex gap-4">
                    <button onclick="generatePyramid()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-100 transition duration-200 active:scale-95">
                        แสดงรูปแบบ
                    </button>
                    <button onclick="clearAll()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] py-3 rounded-xl font-bold transition duration-200">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-6 bg-[#fff5f6] rounded-2xl hidden border-2 border-dashed border-[#ffb3c1] overflow-x-auto">
                    <pre id="starOutput" class="star-output text-center text-xl font-bold text-[#ff4d6d]"></pre>
                </div>
            </div>

            <div class="bg-pink-gradient p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed opacity-95">
                    กรอกจำนวนแถวที่ต้องการ เพื่อสร้างรูปแบบดาว (*) เรียงกันเป็นทรงพีระมิดที่สวยงาม
                </p>
                <div class="space-y-4 text-sm opacity-95">
                    <p class="font-bold underline">✨ เงื่อนไขการคำนวณ</p>
                    <ul class="space-y-3 ml-2">
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>คำนวณช่องว่าง (Space) เพื่อให้ดาวอยู่กึ่งกลาง</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>จำนวนดาวจะเพิ่มทีละ 2 ดวงในแต่ละชั้น</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>แสดงผลพีระมิดสมมาตรตามค่า n</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </main>

    <footer class="bg-[#ffb3c1] text-white text-center py-4 text-sm border-t border-white/10">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ลักขิกา
    </footer>

    <script>
        function generatePyramid() {
            const n = parseInt(document.getElementById('rowInput').value);
            const resultArea = document.getElementById('resultArea');
            const starOutput = document.getElementById('starOutput');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนแถวที่มากกว่า 0 ครับ");
                return;
            }

            let result = "";
            for (let i = 1; i <= n; i++) {
                // ส่วนของเว้นวรรค
                let spaces = " ".repeat(n - i);
                // ส่วนของดาว (1, 3, 5, 7, ...)
                let stars = "*".repeat(2 * i - 1);
                
                result += spaces + stars + "\n";
            }

            resultArea.classList.remove('hidden');
            starOutput.textContent = result;
        }

        function clearAll() {
            document.getElementById('rowInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('starOutput').textContent = "";
        }
    </script>
</body>
</html>