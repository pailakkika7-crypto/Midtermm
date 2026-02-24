<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>2.7 ค้นหาจำนวนเฉพาะ</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Kanit:wght@300;400;500&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Kanit', sans-serif; background-color: #fff0f3; }
        /* Pink Pastel Gradient สำหรับแถบรายละเอียดด้านข้าง */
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
        <div class="bg-white rounded-3xl shadow-2xl flex flex-col md:flex-row max-w-4xl w-full overflow-hidden min-h-[450px] border border-[#ffccd5]">
            
            <div class="p-10 flex-1 flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-[#c9184a] border-l-4 border-[#ff758f] pl-4">2.7 ค้นหาจำนวนเฉพาะ (Prime Number)</h2>
                
                <div class="mb-4">
                    <label class="block text-gray-600 mb-1 text-sm font-medium">ช่วงเริ่มต้น (Start)</label>
                    <input type="number" id="startInput" placeholder="กรอกช่วงเริ่มต้น" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>

                <div class="mb-6">
                    <label class="block text-gray-600 mb-1 text-sm font-medium">ช่วงสิ้นสุด (End)</label>
                    <input type="number" id="endInput" placeholder="กรอกช่วงสิ้นสุด" 
                        class="w-full p-3 border-2 border-[#ffccd5] rounded-xl outline-none focus:border-[#ff758f] focus:ring-4 focus:ring-[#ff758f]/10 transition-all bg-[#fffafb]">
                </div>

                <div class="flex gap-4">
                    <button onclick="findPrimes()" class="flex-1 bg-[#ff758f] hover:bg-[#ff4d6d] text-white py-3 rounded-xl font-bold shadow-lg shadow-pink-100 transition duration-200 active:scale-95">
                        ค้นหา
                    </button>
                    <button onclick="clearForm()" class="flex-1 bg-[#f8edeb] hover:bg-[#fae1dd] text-[#c9184a] py-3 rounded-xl font-bold transition duration-200">
                        ล้างข้อมูล
                    </button>
                </div>
                
                <div id="resultArea" class="mt-6 p-4 bg-[#fff5f6] rounded-2xl hidden border-l-4 border-[#ff758f]">
                    <p class="text-[#c9184a] font-bold mb-2">จำนวนเฉพาะที่พบ: 🌸</p>
                    <div id="primeList" class="text-[#ff4d6d] break-words font-medium text-lg italic"></div>
                </div>
            </div>

            <div class="bg-pink-gradient p-10 flex-1 text-white flex flex-col justify-center">
                <h2 class="text-2xl font-bold mb-6 text-center border-b border-white/30 pb-3">รายละเอียดโจทย์</h2>
                <p class="mb-6 text-center leading-relaxed opacity-95">
                    กรอกช่วงตัวเลขเริ่มต้นและสิ้นสุดเพื่อแสดงตัวเลขเฉพาะในช่วงนั้น
                </p>
                <div class="space-y-4 text-sm opacity-95">
                    <p class="font-bold underline">✨ ความหมายของจำนวนเฉพาะ</p>
                    <ul class="space-y-3 ml-2">
                        <li class="flex items-start gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>จำนวนเฉพาะคือจำนวนที่มีตัวหารลงตัวเพียง 2 ตัว คือ 1 และตัวมันเอง</span>
                        </li>
                        <li class="flex items-start gap-2">
                            <span class="bg-white/30 px-2 rounded-full text-xs">🌸</span>
                            <span>เลข 1 ไม่ถือว่าเป็นจำนวนเฉพาะ</span>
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
        function isPrime(num) {
            if (num <= 1) return false;
            for (let i = 2; i <= Math.sqrt(num); i++) {
                if (num % i === 0) return false;
            }
            return true;
        }

        function findPrimes() {
            const start = parseInt(document.getElementById('startInput').value);
            const end = parseInt(document.getElementById('endInput').value);
            const resultArea = document.getElementById('resultArea');
            const primeList = document.getElementById('primeList');

            if (isNaN(start) || isNaN(end)) {
                alert("กรุณากรอกตัวเลขให้ครบถ้วน");
                return;
            }

            let primes = [];
            const min = Math.min(start, end);
            const max = Math.max(start, end);

            for (let i = min; i <= max; i++) {
                if (isPrime(i)) {
                    primes.push(i);
                }
            }

            resultArea.classList.remove('hidden');
            if (primes.length > 0) {
                primeList.innerText = primes.join(', ');
            } else {
                primeList.innerText = "ไม่พบจำนวนเฉพาะในช่วงนี้";
            }
        }

        function clearForm() {
            document.getElementById('startInput').value = "";
            document.getElementById('endInput').value = "";
            document.getElementById('resultArea').classList.add('hidden');
            document.getElementById('primeList').innerText = "";
        }
    </script>
</body>
</html>