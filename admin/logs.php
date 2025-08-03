<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar">
<head>
  <meta charset="UTF-8" />
  <title>سجل التعديلات</title>
  <style>
    :root {
      --bg-dark: #121212;
      --card-bg: #1e1e1e;
      --text-color: #f1f1f1;
      --accent: #00c853;
      --danger: #ef5350;
      --border-color: #333;
    }

    body {
      margin: 0;
      padding: 20px;
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background-color: var(--bg-dark);
      color: var(--text-color);
      direction: rtl;
    }

    h1 {
      text-align: center;
      margin-bottom: 30px;
      color: var(--accent);
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background-color: var(--card-bg);
      border: 1px solid var(--border-color);
      border-radius: 10px;
      overflow: hidden;
    }

    th, td {
      padding: 14px;
      text-align: center;
      border-bottom: 1px solid var(--border-color);
    }

    th {
      background-color: #2c2c2c;
      color: var(--accent);
    }

    tr:hover {
      background-color: #222;
    }

    .empty {
      text-align: center;
      padding: 30px;
      font-size: 18px;
      color: var(--danger);
    }

    @media (max-width: 768px) {
      table, thead, tbody, th, td, tr {
        display: block;
      }
      thead {
        display: none;
      }
      td {
        position: relative;
        padding-right: 50%;
        text-align: right;
        border: none;
        border-bottom: 1px solid var(--border-color);
      }
      td::before {
        position: absolute;
        right: 10px;
        top: 10px;
        font-weight: bold;
        color: var(--accent);
      }
      td:nth-of-type(1)::before { content: "المستخدم"; }
      td:nth-of-type(2)::before { content: "العملية"; }
      td:nth-of-type(3)::before { content: "التاريخ"; }
      td:nth-of-type(4)::before { content: "التفاصيل"; }
    }
  </style>
</head>
<body>
  <h1>📜 سجل التعديلات</h1>

  <table id="logTable">
    <thead>
      <tr>
        <th>اسم المستخدم</th>
        <th>العملية</th>
        <th>التاريخ</th>
        <th>التفاصيل</th>
      </tr>
    </thead>
    <tbody id="logBody">
      <tr><td colspan="4" class="empty">جاري التحميل...</td></tr>
    </tbody>
  </table>

  <script>
    function formatDetails(details) {
      return details.split("\n").map(line => {
        const match = line.match(/^\[(\d+)\]\[(\d+)\] من: "(.*)" إلى: "(.*)"$/);
        if (match) {
          const [, row, col, from, to] = match;
          return `الخلية (${row},${col}) تغيرت من "${from}" إلى "${to}"`;
        }
        return line;
      }).join("\n");
    }

    fetch("logs.txt?v=" + new Date().getTime())
      .then(res => res.text())
      .then(text => {
        const tbody = document.getElementById("logBody");
        tbody.innerHTML = ""; // مسح القديم

        const lines = text.trim().split(/-{10,}/); // كل عملية
        const rows = lines
          .map(entry => {
            const match = entry.match(/^(.+?) - المستخدم \[(.+?)\] (.+?):\s*(.*)$/ms);
            if (!match) return null;
            const [, time, user, action, details] = match;
            return { time, user, action, details: details.trim() };
          })
          .filter(Boolean);

        if (rows.length === 0) {
          tbody.innerHTML = `<tr><td colspan="4" class="empty">لا توجد تعديلات بعد.</td></tr>`;
        } else {
          rows.forEach(row => {
            const tr = document.createElement("tr");
            tr.innerHTML = `
              <td>${row.user}</td>
              <td>${row.action}</td>
              <td>${row.time}</td>
              <td style="white-space: pre-line; text-align: right;">${formatDetails(row.details)}</td>
            `;
            tbody.appendChild(tr);
          });
        }
      })
      .catch(() => {
        document.getElementById("logBody").innerHTML = `
          <tr><td colspan="4" class="empty">❌ فشل في تحميل السجل.</td></tr>
        `;
      });
  </script>
</body>
</html>
