<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>1.6 เช็คเลขคู่หรือเลขคี่</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* Pink Pastel Gradient สำหรับแถบด้านข้าง */
        .bg-pink-gradient { background: linear-gradient(135deg, #ffb3c1 0%, #ff8fa3 100%); }
    </style>
</head>
<body class="min-h-screen flex flex-col">

    <nav class="bg-[#ffb3c1] text-white p-4 flex justify-between items-center px-10 shadow-lg">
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
        <div class="bg-white rounded-3xl shadow-2xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden border border-[#ffccd5]">
            
            <div class="p-10 flex-1">
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a] border-l-4 border-[#ff758f] pl-4">1.6 เช็คเลขคู่หรือเลขคี่</h2>
                <div class="mb-6">
                    <label class="block text-gray-600 mb-2 font-medium">กรอกตัวเลข</label>
                    <input type="number" id="numberInput" placeholder="กรอกตัวเลข" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>
                <div class="flex gap-4">
                    <button onclick="checkNumber()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-100 transition duration-200 active:scale-95">
                        ตรวจสอบ
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] py-3 rounded-xl font-bold transition duration-200">
                        เคลียร์ผลลัพธ์
                    </button>
                </div>
                <div id="resultArea" class="mt-8 text-center text-2xl font-bold min-h-[40px]"></div>
            </div>

            <div class="bg-pink-gradient p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">วิธีการตรวจสอบ</h2>
                <p class="mb-6 text-center opacity-95">โปรแกรมจะตรวจสอบตัวเลขที่กรอกว่าเป็นเลขคู่หรือเลขคี่ โดยมีหลักการดังนี้:</p>
                <ul class="space-y-4 text-lg">
                    <li class="flex items-center gap-3">
                        <span class="bg-white/30 px-2 rounded-full text-sm">🌸</span>
                        <span>เลขคู่: หารด้วย 2 ลงตัว (เศษเป็น 0)</span>
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="bg-white/30 px-2 rounded-full text-sm">🌸</span>
                        <span>เลขคี่: หารด้วย 2 ไม่ลงตัว</span>
                    </li>
                </ul>
            </div>
        </div>
    </main>

    <footer class="bg-[#ffb3c1] text-white text-center py-4 text-sm border-t border-white/10">
        © 2024 ข้อสอบกลางภาค สงวนลิขสิทธิ์ ลักขิกา
    </footer>

    <script>
        function checkNumber() {
            const input = document.getElementById('numberInput').value;
            const resultArea = document.getElementById('resultArea');
            
            if (input === "") {
                alert("กรุณากรอกตัวเลขก่อนครับ");
                return;
            }

            const num = parseInt(input);
            if (num % 2 === 0) {
                resultArea.innerText = `เลข ${num} คือ : เลขคู่ 🌸`;
                resultArea.className = "mt-8 text-center text-2xl font-bold text-[#ff4d6d] animate-bounce";
            } else {
                resultArea.innerText = `เลข ${num} คือ : เลขคี่ ✨`;
                resultArea.className = "mt-8 text-center text-2xl font-bold text-[#ff758f]";
            }
        }

        function clearForm() {
            document.getElementById('numberInput').value = "";
            document.getElementById('resultArea').innerText = "";
            document.getElementById('resultArea').className = "mt-8 text-center text-2xl font-bold";
        }
    </script>
</body>
</html>