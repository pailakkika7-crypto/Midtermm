<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.4 สร้างรูปแบบตัวเลขสามเหลี่ยม</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        .triangle-output {
            line-height: 1.6;
            letter-spacing: 0.25em;
        }
        /* Pink Pastel Gradient สำหรับแถบรายละเอียด */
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
                <h2 class="text-2xl font-bold text-[#c9184a] border-l-4 border-[#ff758f] pl-4">2.4 สร้างรูปแบบตัวเลข</h2>
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a] border-l-4 border-[#ff758f] pl-4">สามเหลี่ยม</h2>
                <div class="mb-6">
                    <label class="block text-gray-600 mb-2 font-medium">กรอกจำนวนแถว (n)</label>
                    <input type="number" id="rowsInput" placeholder="กรอกค่า n" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>
                <div class="flex gap-4">
                    <button onclick="generateTriangle()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-100 transition duration-200 active:scale-95">
                        แสดงรูปแบบ
                    </button>
                    <button onclick="resetForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] py-3 rounded-xl font-bold transition duration-200">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-8 p-6 bg-[#fff5f6] rounded-2xl hidden border-2 border-dashed border-[#ffb3c1]">
                    <pre id="triangleOutput" class="triangle-output text-center font-mono text-xl font-bold text-[#ff4d6d]"></pre>
                </div>
            </div>

            <div class="bg-pink-gradient p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed opacity-95">
                    กรอกจำนวนแถวที่ต้องการ แล้วโปรแกรมจะสร้างรูปแบบตัวเลขเรียงกันเป็นรูปสามเหลี่ยม
                </p>
                <div class="space-y-4 text-sm opacity-95">
                    <p class="font-bold underline">✨ เงื่อนไขการคำนวณ</p>
                    <ul class="space-y-3 ml-2">
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>ใช้ Loop ซ้อน (Nested Loop) ในการสร้าง</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>แถวที่ i จะแสดงตัวเลขตั้งแต่ 1 ถึง i</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>รองรับการแสดงผลแบบ Dynamic ตามค่า n</span>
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
        function generateTriangle() {
            const n = parseInt(document.getElementById('rowsInput').value);
            const resultArea = document.getElementById('resultArea');
            const triangleOutput = document.getElementById('triangleOutput');

            if (isNaN(n) || n < 1) {
                alert("กรุณากรอกจำนวนแถวที่มากกว่า 0 ครับ");
                return;
            }

            let pattern = "";
            for (let i = 1; i <= n; i++) {
                let row = "";
                for (let j = 1; j <= i; j++) {
                    row += j + " ";
                }
                pattern += row.trim() + "\n";
            }

            resultArea.classList.remove('hidden');
            triangleOutput.innerText = pattern;
            // เพิ่ม Animation เบาๆ เมื่อแสดงผล
            triangleOutput.style.opacity = 0;
            setTimeout(() => {
                triangleOutput.style.transition = "opacity 0.5s ease";
                triangleOutput.style.opacity = 1;
            }, 50);
        }

        function resetForm() {
            document.getElementById('rowsInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
        }
    </script>
</body>
</html>