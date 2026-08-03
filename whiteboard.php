<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Master Board - Punjab Warrior Classes</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #0a192f; color: white; display: flex; flex-direction: column; height: 100vh; overflow: hidden; }
        
        /* Main Layout */
        .main-workspace { display: flex; flex: 1; overflow: hidden; position: relative; }
        
        /* Canvas Area */
        .canvas-container { flex: 1; position: relative; overflow: hidden; background-color: #ffffff; transition: background-color 0.3s; }
        canvas { display: block; width: 100%; height: 100%; }
        
        /* Right Vertical Page Manager (Patti) */
        .page-sidebar { width: 120px; background: #071224; border-left: 2px solid #ff6b6b; display: flex; flex-direction: column; align-items: center; padding: 15px 0; overflow-y: auto; z-index: 10; }
        .page-item { width: 90%; background: rgba(255,255,255,0.1); border: 2px solid transparent; border-radius: 8px; margin-bottom: 15px; padding: 10px 5px; text-align: center; cursor: pointer; transition: 0.3s; position: relative; }
        .page-item.active { border-color: #ff6b6b; background: rgba(255, 107, 107, 0.2); }
        .page-number { font-weight: bold; margin-bottom: 5px; font-size: 14px; }
        .page-controls-mini { display: flex; justify-content: center; gap: 10px; margin-top: 5px; }
        .page-controls-mini button { background: transparent; border: none; color: white; cursor: pointer; font-size: 16px; }
        .page-controls-mini button:hover { color: #ff6b6b; }

        /* Unified Bottom Master Menu Bar */
        .toolbar { background: #0a192f; border-top: 2px solid #ff6b6b; padding: 10px 15px; display: flex; justify-content: space-between; align-items: center; z-index: 30; flex-wrap: nowrap; overflow-x: auto; }
        .toolbar::-webkit-scrollbar { height: 5px; }
        .toolbar::-webkit-scrollbar-thumb { background: #ff6b6b; border-radius: 5px; }

        .tool-group { display: flex; align-items: center; gap: 10px; background: rgba(255,255,255,0.05); padding: 8px 12px; border-radius: 12px; flex-shrink: 0; }
        .tool-btn { background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(255, 255, 255, 0.2); color: white; padding: 8px 12px; border-radius: 8px; cursor: pointer; font-weight: bold; display: flex; align-items: center; gap: 5px; font-size: 13px; transition: 0.3s; }
        .tool-btn:hover, .tool-btn.active { background: #ff6b6b; border-color: #ff6b6b; }
        
        /* Dropdowns for Master Bar */
        .dropdown { position: relative; }
        .dropdown-content { display: none; position: absolute; bottom: 100%; left: 50%; transform: translateX(-50%); background: #071224; border: 1px solid #ff6b6b; border-radius: 8px; margin-bottom: 10px; min-width: 160px; overflow: hidden; box-shadow: 0 -10px 20px rgba(0,0,0,0.5); z-index: 50; }
        .dropdown:hover .dropdown-content { display: block; }
        .dropdown-btn { background: transparent; border: none; color: white; padding: 12px; text-align: left; width: 100%; cursor: pointer; border-bottom: 1px solid rgba(255,255,255,0.1); font-size: 14px; }
        .dropdown-btn:hover { background: #ff6b6b; }

        /* Timer UI inside Dropdown */
        .timer-box { padding: 15px; text-align: center; }
        .timer-display { display: flex; justify-content: center; align-items: center; gap: 5px; font-size: 20px; color: #ff6b6b; font-weight: bold; margin-bottom: 10px; }
        .timer-display input { width: 40px; background: transparent; border: 1px solid #ff6b6b; color: white; text-align: center; font-size: 18px; border-radius: 4px; padding: 2px; }
        .timer-box button { background: #ff6b6b; color: white; border: none; padding: 5px 10px; border-radius: 5px; cursor: pointer; font-weight: bold; font-size: 12px; margin: 0 2px; }

        /* Color Picker */
        .color-picker { display: flex; gap: 5px; border-left: 1px solid rgba(255, 255, 255, 0.2); padding-left: 10px; flex-wrap: wrap; width: 150px; }
        .color-btn { width: 20px; height: 20px; border-radius: 50%; cursor: pointer; border: 2px solid transparent; transition: 0.3s; }
        .color-btn:hover, .color-btn.active { transform: scale(1.2); border-color: white; }

        .bg-color-picker { display: flex; align-items: center; gap: 5px; font-size: 13px; font-weight: bold; margin-left: 5px; }
    </style>
</head>
<body>

    <div class="main-workspace">
        <!-- Canvas -->
        <div class="canvas-container" id="boardContainer">
            <canvas id="teachingBoard"></canvas>
        </div>

        <!-- Right Vertical Page Manager (Patti) -->
        <div class="page-sidebar" id="pageManagerList">
            <!-- Pages will render here -->
        </div>
    </div>

    <!-- Master Unified Bottom Menu Bar -->
    <div class="toolbar">
        
        <!-- Group 1: Page & Screen -->
        <div class="tool-group">
            <button class="tool-btn" id="addPageBtn">➕ New Page</button>
            <button class="tool-btn" id="fullScreenBtn">⛶ Full Screen</button>
        </div>

        <!-- Group 2: Advanced Tools Dropdowns -->
        <div class="tool-group">
            <div class="dropdown">
                <button class="tool-btn">📐 Math ▼</button>
                <div class="dropdown-content">
                    <button class="dropdown-btn" onclick="drawShape('rectangle')">▭ Rectangle</button>
                    <button class="dropdown-btn" onclick="drawShape('circle')">◯ Circle</button>
                    <button class="dropdown-btn" onclick="drawShape('triangle')">△ Triangle</button>
                    <button class="dropdown-btn" onclick="drawShape('line')">➖ Straight Line</button>
                </div>
            </div>

            <div class="dropdown">
                <button class="tool-btn">🌍 Maps ▼</button>
                <div class="dropdown-content">
                    <button class="dropdown-btn" onclick="loadMap('https://upload.wikimedia.org/wikipedia/commons/e/ec/Punjab_in_India_%28disputed_hatched%29.svg')">🗺️ Punjab Map</button>
                    <button class="dropdown-btn" onclick="loadMap('https://upload.wikimedia.org/wikipedia/commons/5/55/India_map_en.svg')">🇮🇳 India Map</button>
                    <button class="dropdown-btn" onclick="loadMap('https://upload.wikimedia.org/wikipedia/commons/8/80/World_map_-_low_resolution.svg')">🌐 World Map</button>
                </div>
            </div>

            <div class="dropdown">
                <button class="tool-btn">⏱ Timer ▼</button>
                <div class="dropdown-content timer-box">
                    <div class="timer-display">
                        <input type="number" id="minInput" value="05" min="0" max="60">:
                        <input type="number" id="secInput" value="00" min="0" max="59">
                    </div>
                    <div>
                        <button id="startTimer">▶ Start</button>
                        <button id="resetTimer" style="background:transparent; border:1px solid #ff6b6b; color:#ff6b6b;">↺ Reset</button>
                    </div>
                </div>
            </div>
            
            <div class="bg-color-picker">
                BG: <input type="color" id="boardBgColor" value="#ffffff" style="cursor: pointer; width: 25px; height: 25px; border: none; border-radius: 4px;">
            </div>
        </div>

        <!-- Group 3: Core Drawing Tools -->
        <div class="tool-group">
            <button class="tool-btn active" id="penBtn">✏️ Pen</button>
            <button class="tool-btn" id="eraserBtn">🧽 Eraser</button>
            
            <input type="range" id="toolSize" min="1" max="50" value="3" style="width: 70px; margin: 0 5px;">
            
            <div class="color-picker">
                <div class="color-btn active" style="background:#000000; border:1px solid #fff;" data-color="#000000"></div>
                <div class="color-btn" style="background:#ffffff;" data-color="#ffffff"></div>
                <div class="color-btn" style="background:#ff3333;" data-color="#ff3333"></div>
                <div class="color-btn" style="background:#3366ff;" data-color="#3366ff"></div>
                <div class="color-btn" style="background:#00cc66;" data-color="#00cc66"></div>
                <div class="color-btn" style="background:#ffcc00;" data-color="#ffcc00"></div>
                <div class="color-btn" style="background:#9933ff;" data-color="#9933ff"></div>
                <div class="color-btn" style="background:#ff66cc;" data-color="#ff66cc"></div>
                <div class="color-btn" style="background:#8b4513;" data-color="#8b4513"></div>
                <div class="color-btn" style="background:#00ffff;" data-color="#00ffff"></div>
            </div>
        </div>

        <!-- Group 4: Actions -->
        <div class="tool-group">
            <input type="file" id="fileUpload" accept=".jpg,.png,.pdf,.ppt" style="display: none;">
            <button class="tool-btn" onclick="document.getElementById('fileUpload').click()" style="background:#3b82f6;">📁 Import</button>
            <button class="tool-btn" id="clearBtn" style="background:#ef4444;">🗑️ Clear Board</button>
        </div>
    </div>

    <script>
        // --- Full Screen Logic ---
        const fullScreenBtn = document.getElementById('fullScreenBtn');
        fullScreenBtn.addEventListener('click', () => {
            if (!document.fullscreenElement) {
                document.documentElement.requestFullscreen().catch(err => {
                    alert(`Error attempting to enable fullscreen: ${err.message}`);
                });
                fullScreenBtn.innerHTML = "◱ Exit Screen";
            } else {
                document.exitFullscreen();
                fullScreenBtn.innerHTML = "⛶ Full Screen";
            }
        });

        // --- Core Setup ---
        const canvas = document.getElementById('teachingBoard');
        const ctx = canvas.getContext('2d');
        const boardContainer = document.getElementById('boardContainer');

        function resizeCanvas() {
            canvas.width = boardContainer.clientWidth;
            canvas.height = boardContainer.clientHeight;
            if(pages.length > 0) restorePage(currentPageIndex);
        }
        window.addEventListener('resize', resizeCanvas);

        // --- PAGE MANAGEMENT SYSTEM (Vertical Patti) ---
        let pages = [];
        let currentPageIndex = 0;
        const pageList = document.getElementById('pageManagerList');

        function saveCurrentPage() {
            if(pages.length > 0) pages[currentPageIndex] = ctx.getImageData(0, 0, canvas.width, canvas.height);
        }

        function restorePage(index) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            if(pages[index]) ctx.putImageData(pages[index], 0, 0);
            renderPageManager();
        }

        function createNewPage() {
            saveCurrentPage();
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            pages.push(ctx.getImageData(0, 0, canvas.width, canvas.height));
            currentPageIndex = pages.length - 1;
            renderPageManager();
        }

        function renderPageManager() {
            pageList.innerHTML = '';
            pages.forEach((pageData, index) => {
                let div = document.createElement('div');
                div.className = `page-item ${index === currentPageIndex ? 'active' : ''}`;
                div.innerHTML = `
                    <div class="page-number" onclick="switchToPage(${index})">Page ${index + 1}</div>
                    <div class="page-controls-mini">
                        <button onclick="movePageUp(${index}, event)">▲</button>
                        <button onclick="movePageDown(${index}, event)">▼</button>
                    </div>
                `;
                pageList.appendChild(div);
            });
        }

        function switchToPage(index) {
            saveCurrentPage(); currentPageIndex = index; restorePage(currentPageIndex);
        }

        function movePageUp(index, event) {
            event.stopPropagation();
            if (index > 0) {
                saveCurrentPage();
                let temp = pages[index]; pages[index] = pages[index - 1]; pages[index - 1] = temp;
                if(currentPageIndex === index) currentPageIndex = index - 1;
                else if(currentPageIndex === index - 1) currentPageIndex = index;
                restorePage(currentPageIndex);
            }
        }

        function movePageDown(index, event) {
            event.stopPropagation();
            if (index < pages.length - 1) {
                saveCurrentPage();
                let temp = pages[index]; pages[index] = pages[index + 1]; pages[index + 1] = temp;
                if(currentPageIndex === index) currentPageIndex = index + 1;
                else if(currentPageIndex === index + 1) currentPageIndex = index;
                restorePage(currentPageIndex);
            }
        }

        document.getElementById('addPageBtn').addEventListener('click', createNewPage);
        resizeCanvas(); createNewPage();

        // --- DRAWING SYSTEM ---
        let drawing = false, isEraser = false;
        let currentColor = '#000000';
        let penSize = 3, eraserSize = 25;

        function startPos(e) { drawing = true; draw(e); }
        function endPos() { drawing = false; ctx.beginPath(); saveCurrentPage(); }
        
        function draw(e) {
            if (!drawing) return;
            ctx.lineWidth = isEraser ? eraserSize : penSize;
            ctx.lineCap = 'round'; ctx.lineJoin = 'round';
            if (isEraser) {
                ctx.globalCompositeOperation = "destination-out"; ctx.strokeStyle = "rgba(0,0,0,1)"; 
            } else {
                ctx.globalCompositeOperation = "source-over"; ctx.strokeStyle = currentColor;
            }

            const rect = canvas.getBoundingClientRect();
            ctx.lineTo(e.clientX - rect.left, e.clientY - rect.top);
            ctx.stroke();
            ctx.beginPath();
            ctx.moveTo(e.clientX - rect.left, e.clientY - rect.top);
        }

        canvas.addEventListener('mousedown', startPos);
        canvas.addEventListener('mouseup', endPos);
        canvas.addEventListener('mousemove', draw);

        // --- TOOLBAR LOGIC ---
        document.getElementById('toolSize').addEventListener('input', (e) => {
            if(isEraser) eraserSize = e.target.value; else penSize = e.target.value;
        });

        document.getElementById('clearBtn').addEventListener('click', () => {
            ctx.clearRect(0, 0, canvas.width, canvas.height); saveCurrentPage();
        });

        document.getElementById('penBtn').addEventListener('click', function() {
            isEraser = false; ctx.globalCompositeOperation = "source-over";
            this.classList.add('active'); document.getElementById('eraserBtn').classList.remove('active');
        });

        document.getElementById('eraserBtn').addEventListener('click', function() {
            isEraser = true;
            this.classList.add('active'); document.getElementById('penBtn').classList.remove('active');
        });

        document.querySelectorAll('.color-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                if(isEraser) document.getElementById('penBtn').click();
                document.querySelectorAll('.color-btn').forEach(c => c.classList.remove('active'));
                this.classList.add('active');
                currentColor = this.getAttribute('data-color');
            });
        });

        document.getElementById('boardBgColor').addEventListener('input', (e) => {
            boardContainer.style.backgroundColor = e.target.value;
        });

        // --- CUSTOM TIMER SYSTEM ---
        let timerInterval = null;
        let minInput = document.getElementById('minInput'), secInput = document.getElementById('secInput'), startBtn = document.getElementById('startTimer');

        startBtn.addEventListener('click', () => {
            if(timerInterval) {
                clearInterval(timerInterval); timerInterval = null; startBtn.innerText = "▶ Start";
            } else {
                startBtn.innerText = "⏸ Pause";
                timerInterval = setInterval(() => {
                    let m = parseInt(minInput.value), s = parseInt(secInput.value);
                    if(s > 0) { s--; } 
                    else if (m > 0) { m--; s = 59; } 
                    else { clearInterval(timerInterval); timerInterval = null; startBtn.innerText = "▶ Start"; alert("Time is up!"); return; }
                    minInput.value = m < 10 ? "0"+m : m; secInput.value = s < 10 ? "0"+s : s;
                }, 1000);
            }
        });

        document.getElementById('resetTimer').addEventListener('click', () => {
            clearInterval(timerInterval); timerInterval = null; startBtn.innerText = "▶ Start"; minInput.value = "05"; secInput.value = "00";
        });

        // --- MATHS GEOMETRY SHAPES ---
        window.drawShape = function(type) {
            ctx.globalCompositeOperation = "source-over";
            ctx.beginPath(); ctx.strokeStyle = currentColor; ctx.lineWidth = penSize;
            let cx = canvas.width / 2, cy = canvas.height / 2;

            if(type === 'rectangle') { ctx.rect(cx - 150, cy - 100, 300, 200); } 
            else if(type === 'circle') { ctx.arc(cx, cy, 150, 0, Math.PI * 2); } 
            else if(type === 'triangle') { ctx.moveTo(cx, cy - 150); ctx.lineTo(cx + 150, cy + 150); ctx.lineTo(cx - 150, cy + 150); ctx.closePath(); } 
            else if(type === 'line') { ctx.moveTo(cx - 200, cy); ctx.lineTo(cx + 200, cy); }
            ctx.stroke(); saveCurrentPage();
        };

        // --- GEOGRAPHY MAPS IMPORT ---
        window.loadMap = function(url) {
            const img = new Image(); img.crossOrigin = "Anonymous";
            img.onload = function() {
                createNewPage();
                let scale = Math.min((canvas.width - 100) / img.width, (canvas.height - 100) / img.height);
                let x = (canvas.width / 2) - (img.width / 2) * scale, y = (canvas.height / 2) - (img.height / 2) * scale;
                ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
                saveCurrentPage();
            };
            img.src = url;
        };

        // Local Image Import
        document.getElementById('fileUpload').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if(file && file.type.match('image.*')) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    const img = new Image();
                    img.onload = function() {
                        createNewPage();
                        let scale = Math.min(canvas.width / img.width, canvas.height / img.height);
                        let x = (canvas.width / 2) - (img.width / 2) * scale, y = (canvas.height / 2) - (img.height / 2) * scale;
                        ctx.drawImage(img, x, y, img.width * scale, img.height * scale);
                        saveCurrentPage();
                    }
                    img.src = event.target.result;
                }
                reader.readAsDataURL(file);
            } else { alert("Only Images (JPG/PNG) are directly supported here. Use a server module for PDFs."); }
        });
    </script>
</body>
</html>