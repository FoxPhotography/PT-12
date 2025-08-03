<?php
session_start();
$is_admin = isset($_SESSION['username']) && $_SESSION['username'] === 'fox';
?>
<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Anatomy 3</title>
  <link rel="stylesheet" href="../../style.css?v=2.1">
  <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;700&display=swap" rel="stylesheet">
  <link rel="manifest" href="/manifest.json">
  <link rel="icon" href="https://i.ibb.co/RG3RgPzK/PT-12-20250714-072826-0000-copy.png">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
   body {
  font-family: 'Tajawal', sans-serif;
}
    h2 {
        text-align: center;
    }
    .posts-section {
      max-width: 1000px;
      margin: auto;
      background: var(--primary-color);
      padding: 5px;
      border-radius: 10px;
      color: var(--secondary-color);
    }

    textarea {
      width: 100%;
      height: 120px;
      padding: 10px;
      background: var(--background-color);
      color: #fff;
      border: 1px solid #444;
      border-radius: 6px;
      margin-bottom: 10px;
      resize: vertical;
    }

    button {
      padding: 10px 20px;
      background: #00c853;
      border: none;
      border-radius: 6px;
      color: white;
      cursor: pointer;
    }

    .post-card {
      background: var(--background-color);
      color: var(--secondary-color);
      padding: 15px;
      margin-top: 20px;
      border-radius: 8px;
      border: 1px solid #444;
    }

    .post-card .info {
      font-size: 13px;
      color: #999;
      margin-bottom: 10px;
    }

    .post-card .content {
      font-size: 15px;
      white-space: pre-wrap;
      line-height: 1.6;
    }
    
    .delete-btn {
    margin-top: 12px;
    background-color: #c62828;
    color: white;
    padding: 6px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    font-size: 14px;
    }

    #posts {
    max-height: 400px;
    overflow-y: auto;
    padding-right: 10px;
    scrollbar-width: thin;
    scrollbar-color: var(--primary-color) var(--background-color);
    scroll-behavior: smooth;
    }

    /* تحسين شكل السكرول في كروم */
    #posts::-webkit-scrollbar {
    width: 8px;
    }
    #posts::-webkit-scrollbar-thumb {
    background-color: #555;
    border-radius: 10px;
    }
    #posts::-webkit-scrollbar-track {
    background-color: var(--primary-color);
    }

    .active-icon {
        }
    .dynamic-island {
        position: relative;
        margin: 30px auto 10px;
        margin-top: 5px;
        background: var(--primary-color);
        padding: 10px 25px;
        width: fit-content;
        border-radius: 30px;
        display: flex;
        gap: 15px;
        box-shadow: 0 0 10px rgba(0,0,0,0.3);
        justify-content: center;
        align-items: center;
        transition: all 0.3s ease;
        }

        .island-icon {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--background-color);
        color: var(--secondary-color);
        border-radius: 50%;
        cursor: pointer;
        transition: background 0.3s;
        font-size: 20px;
        }


        .island-icon:hover {
        background: #00c853;
        transition: transform 0.3s ease;
        transform: scale(1.12);
        }

        .content-panels {
        margin-top: 20px;
        justify-content: center;
        }

        .content-panel {
        margin: 20px auto;
        max-width: 800px;
        background: var(--primary-color);
        padding: 20px;
        border-radius: 10px;
        color: #fff;
        box-shadow: 0 0 5px rgba(0,0,0,0.4);
        }

        //الصوتيات
.custom-player {
  display: flex;
  align-items: center;
  justify-content: center;
  flex-wrap: wrap;
  gap: 10px;
  width: 100%;
  max-width: 700px;
  margin: 0 auto;
  padding: 10px 15px;
  background: var(--primary-color);
  border-radius: 10px;
  box-shadow: 0 2px 6px rgba(0,0,0,0.4);
  box-sizing: border-box;
}

.custom-player button {
  background: #00c853;
  border: none;
  border-radius: 6px;
  padding: 8px 14px;
  color: white;
  cursor: pointer;
  font-size: 16px;
  flex-shrink: 0; /* عشان الأزرار متتصغرش */
}

.custom-player #seekBar {
  flex-grow: 1;
  min-width: 100px;
  max-width: 100%;
  height: 5px;
  border-radius: 4px;
  background: #ccc;
  appearance: none;
  outline: none;
  cursor: pointer;
}

#seekBar::-webkit-slider-thumb {
  appearance: none;
  width: 12px;
  height: 12px;
  border-radius: 50%;
  background: #00c853;
  cursor: pointer;
}

#currentTime,
#duration {
  font-size: 13px;
  color: var(--secondary-color);
  white-space: nowrap;
}

#speedBtn {
  width: 40px;
  text-align: center;
  padding: 8px;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
  flex-shrink: 0;
}

.audio-list {
  list-style: none;
  padding: 0;
  margin-top: 20px;
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.audio-list li {
  background: var(--primary-color);
  color: var(--secondary-color);
  padding: 12px 16px;
  border-radius: 8px;
  cursor: pointer;
  transition: all 0.3s ease;
  box-shadow: 0 2px 6px rgba(0, 0, 0, 0.3);
  font-size: 15px;
  display: flex;
  align-items: center;
  justify-content: space-between;
}

.audio-list li:hover {
  background-color: #00c853;
  color: white;
  transform: translateY(-2px);
}

.audio-list li::before {
  content: "🎵";
  margin-right: 10px;
  font-size: 18px;
}
.upload-box {
  background: #2b2b2b;
  padding: 20px;
  border-radius: 10px;
  max-width: 500px;
  margin: 20px auto;
  text-align: center;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.4);
}



.upload-btn {
  display: block;
  background: #00c853;
  color: white;
  border: none;
  padding: 10px 18px;
  border-radius: 6px;
  font-size: 15px;
  cursor: pointer;
  margin: 5px auto;
  transition: background 0.3s;
}


.upload-btn:hover {
  background: #009b40;
}

.upload-label {
  display: block;
  background: var(--background-color);
  color: var(--secondary-color);
  padding: 12px 20px;
  text-align: center;              /* ✅ دي اللي بتخلي النص في المنتصف */
  border-radius: 8px;
  cursor: pointer;
  width: fit-content;
  margin: 0 auto;                  /* ✅ ودي اللي بتخلي الزر نفسه في منتصف الصفحة */
  transition: background 0.3s ease;
  box-shadow: 0 0 8px rgba(0, 0, 0, 0.4);
}

.upload-label:hover {
  background: #00c853;
}

#selectedFileInfo {
    display: block;
    text-align: center;
    margin: 0 auto;
    color: var(--secondary-color);
}

#customFileName {
    background: var(--background-color);
    color: var(--secondary-color;)
}
  </style>
</head>
<body class="light-mode">
    <header>
      <div class="header-container">
        <div>
            <button id="theme-toggle" class="theme-toggle" aria-label="Toggle Theme">
                <div class="icon-wrapper">
                    <i class="fas fa-sun sun-icon"></i>
                    <i class="fas fa-moon moon-icon"></i>
                </div>
            </button>
        </div>
      </div>
      <nav id="links">
        <a href="../../index.html?v=2" class="bn8"><i class="fa fa-home"></i> Home</a>
        <button id="openSidebarBtn" class="bn5">Anatomy 3</button>
        <div id="sidebar" class="sidebar">
          <a href="#" class="closebtn" onclick="closeSidebar()">&times;</a>
          <h2 id="sidebarname">Anatomy 3</h2>
          <a href="../semester1/semester1.html">Semester 1</a> 
          <a href="../semester2/semester2.html">Semester 2</a>
          <a href="semester3.html">Semester 3</a>
          <a href="../semester4/semester4.html">Semester 4</a>
        </div>
      </nav>
    </header>
    <div class="dynamic-island">
        <div class="island-icon" onclick="showPanel('news')"><i class="fas fa-newspaper"></i></div>
        <div class="island-icon" onclick="showAudioPanel(event)"><i class="fas fa-headphones"></i></div>
        <div class="island-icon" onclick="showPanel('video')"><i class="fas fa-video"></i></div>
        <div class="island-icon" onclick="showPanel('questions')"><i class="fas fa-circle-question"></i></div>
        </div>

        <div class="content-panels">
            <div id="news" class="content-panel">
                <section class="posts-section">
                <h2>📘الاخبار</h2>
                <div id="posts">
                    <div class="post-card">جارٍ التحميل...</div>
                </div>
                <div id="postBox" style="margin-top: 30px; display: none;">
                <textarea id="newPost" placeholder="اكتب منشورك هنا..."></textarea>
                <button onclick="sendPost()">نشر</button>
                <div id="postResult" style="margin-top: 10px; color: #00e676;"></div>
                </div>
                </section>
                    </div>
                    <div id="audio" class="content-panel" style="display: none;>
                        <section class="content-panel">
                            <h2 style="color: var(--secondary-color);">🎧 الريكوردات</h2>
                            
                        <div id="audioPlayerContainer">
                            <audio id="audioPlayer" preload="metadata"></audio>
                            <div style="display: flex; justify-content: center;">
                            <div class="custom-player">
                                <button id="playPauseBtn"><i class="fas fa-play"></i></button>

                                <input type="range" id="seekBar" value="0">
                                <span id="currentTime">0:00</span> / <span id="duration">0:00</span>

                                <button id="speedBtn">x1</button>
                            </div>
                            </div>
                            <div id="nowPlaying" style="text-align: center; margin-top: 10px; color: #ccc;"></div>
                            </div>

                            <ul id="audioList" class="audio-list"></ul>

<div id="uploadSection" style="display: none; margin-top: 20px;">
<label class="upload-label" for="audioFileInput">
  اختر ملف صوتي
  <input type="file" id="audioFileInput" accept="audio/*" hidden onchange="handleFileSelection()">
</label>

  <div id="selectedFileInfo" style="margin-top: 10px; display: none;">
    <p>📁File Name:<span id="selectedFileName"></span></p>
    <input type="text" id="customFileName" placeholder="...اسم المحاضرة أو الملف" style="padding: 6px; width: 100%; margin-top: 6px; border-radius: 6px; color: var(--secondary-color);">
    <button class="upload-btn" onclick="uploadAudio()">
      <i class="fas fa-upload"></i> رفع الملف
    </button>
  </div>
</div>




                </section>

        
            </div>
            <div id="video" class="content-panel" style="display: none;">



            </div>
            <div id="questions" class="content-panel" style="display: none;">
        
        
            </div>
    </div>

    

  <script>
    // عرض المنشورات
    function loadPosts() {
      fetch("load_posts.php")
        .then(res => res.text())
        .then(data => {
          document.getElementById("posts").innerHTML = data || "لا توجد منشورات بعد.";
        });
    }

    // محاولة التأكد هل المستخدم مسجّل دخول
    fetch("../../admin/check_session.php")
      .then(res => {
        if (res.status === 200) {
          document.getElementById("newPostContainer").style.display = "block";
        }
      });

    // إرسال منشور جديد
    function sendPost() {
      const post = document.getElementById("newPost").value.trim();
      if (!post) return alert("يرجى كتابة شيء!");

      fetch("save_post.php", {
        method: "POST",
        body: JSON.stringify({ post }),
        headers: {
          "Content-Type": "application/json"
        }
      })
      .then(res => res.text())
      .then(msg => {
        document.getElementById("postResult").textContent = msg;
        document.getElementById("newPost").value = "";
        loadPosts(); // تحديث المشاركات بعد الإرسال
      });
    }
    loadPosts();
    
    // تحقق هل المستخدم أدمن
    fetch("../../admin/check_session.php")
    .then(res => res.json())
    .then(data => {
        if (data.username === "fox") {
        document.getElementById("postBox").style.display = "block";
        }
    });


    function scrollToBottom() {
        const postsBox = document.getElementById("posts");
        postsBox.scrollTop = postsBox.scrollHeight;
        }

        function loadPosts() {
        fetch("load_posts.php")
            .then(res => res.text())
            .then(data => {
            document.getElementById("posts").innerHTML = data || "لا توجد منشورات بعد.";
            scrollToBottom(); // ننزل لآخر بوست تلقائي
            });
        }

    function deletePost(index) {
        if (!confirm("هل أنت متأكد من حذف هذا المنشور؟")) return;

        fetch("delete_post.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ index })
        })
        .then(res => res.text())
        .then(msg => {
            alert(msg);
            loadPosts();
        });
        }
    
function showPanel(panelId, event = null) {
    document.querySelectorAll('.content-panel').forEach(el => el.style.display = 'none');
    document.getElementById(panelId).style.display = 'block';

    // تمييز الأيقونة النشطة
    document.querySelectorAll('.island-icon').forEach(icon => icon.classList.remove('active-icon'));
    if (event) event.target.classList.add('active-icon');
}

function showAudioPanel(event) {
    showPanel('audio', event);  // يعرض بانل الصوت
    loadAudioList();            // يحمل قائمة الصوتيات
}
    


  </script>

  <script>
let audio = document.getElementById("audioPlayer");
let playBtn = document.getElementById("playPauseBtn");
let seekBar = document.getElementById("seekBar");
let currentTimeEl = document.getElementById("currentTime");
let durationEl = document.getElementById("duration");
let speedBtn = document.getElementById("speedBtn");
let nowPlaying = document.getElementById("nowPlaying");

let speedOptions = [1, 1.5, 2];
let currentSpeed = 0;

function loadAudioList() {
  fetch("get_audio_list.php")
    .then(res => res.json())
    .then(files => {
      const list = document.getElementById("audioList");
      list.innerHTML = "";

      if (!Array.isArray(files) || files.length === 0) {
        list.innerHTML = "<li>لا توجد تسجيلات صوتية حاليًا.</li>";
        return;
      }

      files.forEach(file => {
        const li = document.createElement("li");
        li.textContent = file;
        li.onclick = () => {
            audio.src = `uploads/${file}`;
            audio.play();
            nowPlaying.innerHTML = `🎵 Now Playing: ${file}`;
            playBtn.innerHTML = '<i class="fas fa-pause"></i>'; // ✅ تحويل المثلث لعلامة الإيقاف المؤقت
            };

        list.appendChild(li);
      });
    });
}

// زر التشغيل / الإيقاف
playBtn.onclick = () => {
  if (audio.paused) {
    audio.play();
    playBtn.innerHTML = '<i class="fas fa-pause"></i>';
  } else {
    audio.pause();
    playBtn.innerHTML = '<i class="fas fa-play"></i>';
  }
};

// تحديث شريط التقديم والوقت
audio.addEventListener("timeupdate", () => {
  seekBar.value = (audio.currentTime / audio.duration) * 100;
  currentTimeEl.textContent = formatTime(audio.currentTime);
});

audio.addEventListener("loadedmetadata", () => {
  durationEl.textContent = formatTime(audio.duration);
});

seekBar.oninput = () => {
  audio.currentTime = (seekBar.value / 100) * audio.duration;
};

function formatTime(seconds) {
  let mins = Math.floor(seconds / 60);
  let secs = Math.floor(seconds % 60);
  return `${mins}:${secs < 10 ? '0' : ''}${secs}`;
}


// زر تغيير السرعة
speedBtn.onclick = () => {
  currentSpeed = (currentSpeed + 1) % speedOptions.length;
  let rate = speedOptions[currentSpeed];
  audio.playbackRate = rate;
  speedBtn.textContent = `${rate}`;
};

function uploadAudio() {
    const fileInput = document.getElementById("audioFileInput");
    const file = fileInput.files[0];

    if (!file) return alert("يرجى اختيار ملف صوتي!");

    const formData = new FormData();
    formData.append("uploads", file);

    fetch("upload_audio.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        loadAudioList(); // إعادة تحميل قائمة الصوتيات
        fileInput.value = ""; // تفريغ اختيار الملف بعد الرفع
    })
    .catch(err => {
        console.error("❌ فشل رفع الملف:", err);
        alert("حدث خطأ أثناء رفع الملف.");
    });
}

fetch("../../admin/check_session.php")
  .then(res => res.json())
  .then(data => {
    if (data.username) {
      document.getElementById("uploadSection").style.display = "block";
    }
  });

  function handleFileSelection() {
    const fileInput = document.getElementById("audioFileInput");
    const file = fileInput.files[0];

    if (!file) return;

    document.getElementById("selectedFileName").textContent = file.name;
    document.getElementById("selectedFileInfo").style.display = "block";

    // اقتراح اسم مبدأي بدون الامتداد
    const suggestedName = file.name.split('.').slice(0, -1).join('.');
    document.getElementById("customFileName").value = suggestedName;
}

function uploadAudio() {
    const fileInput = document.getElementById("audioFileInput");
    const file = fileInput.files[0];
    const customName = document.getElementById("customFileName").value.trim();

    if (!file) return alert("يرجى اختيار ملف صوتي!");
    if (!customName) return alert("يرجى إدخال اسم المحاضرة!");

    const ext = file.name.split('.').pop(); // نحصل على الامتداد
    const finalName = `${customName}.${ext}`;

    const formData = new FormData();
    formData.append("uploads", file, finalName); // نرسل الاسم الجديد

    fetch("upload_audio.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(msg => {
        alert(msg);
        document.getElementById("audioFileInput").value = "";
        document.getElementById("selectedFileInfo").style.display = "none";
        loadAudioList();
    })
    .catch(err => {
        console.error("❌ فشل رفع الملف:", err);
        alert("حدث خطأ أثناء رفع الملف.");
    });
}

audio.addEventListener("pause", () => {
  playBtn.innerHTML = '<i class="fas fa-play"></i>';
});

audio.addEventListener("play", () => {
  playBtn.innerHTML = '<i class="fas fa-pause"></i>';
});

audio.addEventListener("ended", () => {
  playBtn.innerHTML = '<i class="fas fa-play"></i>';
});

</script>

    <footer>
      <ul>
          <li class="developed"><a href="https://www.instagram.com/elfox.photographer/">Developed By: Ibrahim Asar</a></li>
      </ul>
    </footer>
    <script src="../../theme.js?v=1.0"></script>
  </body>
</html>
