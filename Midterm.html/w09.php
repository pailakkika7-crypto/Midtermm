<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.3 สูตรคูณ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* สไตล์ตารางสูตรคูณสลับสีโทนชมพูพาสเทล */
        .multiplication-row:nth-child(even) { background-color: #fff5f6; }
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
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a] border-l-4 border-[#ff758f] pl-4">2.3 สูตรคูณ</h2>
                <div class="mb-6">
                    <label class="block text-gray-600 mb-2 font-medium">กรอกแม่สูตรคูณ</label>
                    <input type="number" id="multiplierInput" placeholder="กรอกแม่สูตรคูณ" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>
                <div class="flex gap-4">
                    <button onclick="generateTable()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-100 transition duration-200 active:scale-95">
                        แสดงสูตรคูณ
                    </button>
                    <button onclick="resetTable()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] py-3 rounded-xl font-bold transition duration-200">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultContainer" class="mt-8 hidden overflow-hidden rounded-2xl border-2 border-[#ffccd5]">
                    <div class="bg-[#ff758f] text-white text-center py-2 font-bold" id="resultHeader"></div>
                    <div id="tableBody" class="max-h-60 overflow-y-auto bg-white">
                        </div>
                </div>
            </div>

            <div class="bg-pink-gradient p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed opacity-95">
                    กรอก **แม่สูตรคูณ** ที่ต้องการ (เช่น 2, 3, 5) แล้วระบบจะแสดงตารางสูตรคูณตั้งแต่ 1 ถึง 12
                </p>
                <div class="space-y-4 text-sm opacity-95">
                    <p class="font-bold underline">✨ เงื่อนไขการคำนวณ</p>
                    <ul class="space-y-3 ml-2">
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>แสดงผลการคูณตั้งแต่ลำดับที่ 1 ถึง 12</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>สูตรคูณตามแม่ที่ผู้ใช้กำหนด</span>
                        </li>
                        <li class="flex items-center gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>รองรับการแสดงผลผ่านตารางที่อ่านง่าย</span>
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
        function generateTable() {
            const num = parseInt(document.getElementById('multiplierInput').value);
            const container = document.getElementById('resultContainer');
            const tableBody = document.getElementById('tableBody');
            const header = document.getElementById('resultHeader');

            if (isNaN(num)) {
                alert("กรุณากรอกแม่สูตรคูณเป็นตัวเลขครับ");
                return;
            }

            header.innerText = `แม่สูตรคูณแม่ ${num} 🌸`;
            tableBody.innerHTML = '';
            container.classList.remove('hidden');

            for (let i = 1; i <= 12; i++) {
                const row = document.createElement('div');
                row.className = 'multiplication-row flex justify-between px-10 py-2 border-b border-[#ffccd5]/30 text-gray-700';
                row.innerHTML = `
                    <span class="font-medium text-gray-600">${num} x ${i}</span>
                    <span class="font-bold text-[#ff4d6d]">= ${num * i}</span>
                `;
                tableBody.appendChild(row);
            }
        }

        function resetTable() {
            document.getElementById('multiplierInput').value = "";
            document.getElementById('resultContainer').classList.add('hidden');
        }
    </script>
</body>
</html>