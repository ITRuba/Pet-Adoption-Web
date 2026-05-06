<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحة التبرعات</title>
    <link rel="stylesheet" href="donate.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <header>
        <nav>
            <div class="logo">إنقاذ لمساعدة القطط</div>
            <div class="menu-icons"></div>

        </nav>
    </header>
    

    <aside class="sidebar">
        <ul>
            <li><a href="main.php"><i class="fas fa-home"></i> الرئيسية</a></li>
            <li><a href="adopt.php"><i class="fas fa-paw"></i> تبني</a></li>
            <li><a href="lost_cat.php"><i class="fas fa-map-marker"></i> قطط مفقودة</a></li>
            <li><a href="donate.php" class="active"><i class="fas fa-hand-holding-heart"></i> تبرع</a></li>
            <li><a href="add_cat.php"><i class="fas fa-plus"></i> إضافة إعلان</a></li>
            <li><a href="login.php" ><i class="fas fa-user-circle"></i>تسجيل الدخول</a> </li>
        </ul>
    </aside>

    <main>
        <h2>تبرع لمساعدة القطط</h2>
        <div id="donation-sections" class="cats-grid"></div>
    </main>

    <script>
        const sections = [
            { id: "shelter", name: "🏠 الملجأ", description: "ساعد في توفير مأوى آمن للقطط.", image: "images/shelter.jpg" },
            { id: "food", name: "🍖 الطعام", description: "ساعد في توفير طعام للقطط الجائعة.", image: "images/food.jpg" },
            { id: "medical", name: "💉 الطبيب", description: "ساعد في توفير الرعاية الصحية للقطط.", image: "images/medical.jpg" },
            { id: "toys", name: "🧸 الألعاب", description: "ساعد في توفير ألعاب للقطط.", image: "images/toys.jpg" },
            { id: "cleaning", name: "🧼 النظافة", description: "ساعد في توفير منتجات النظافة للقطط.", image: "images/cleaning.jpg" }
        ];

        const container = document.getElementById("donation-sections");

        sections.forEach(section => {
            const card = document.createElement("div");
            card.className = "cat-card";
            card.id = section.id;

            card.innerHTML = `
                <img src="${section.image}" alt="${section.name}">
                <h3>${section.name}</h3>
                <p>${section.description}</p>
                <progress id="${section.id}-progress" value="0" max="100"></progress>
                <p id="${section.id}-count">0%</p>
                <input type="number" id="${section.id}-amount" placeholder="أدخل المبلغ">
                <button onclick="donate('${section.name}', '${section.id}')">تبرع</button>
            `;

            container.appendChild(card);
        });

        function donate(sectionName, sectionId) {
            const amount = document.getElementById(`${sectionId}-amount`).value;
            if (amount && amount > 0) {
                alert(`تم التبرع بمبلغ ${amount} ريال لفئة ${sectionName}. شكرًا لك!`);
                updateProgress(sectionId, amount);
            } else {
                alert("يرجى إدخال مبلغ صحيح.");
            }
        }

        function updateProgress(sectionId, amount) {
            const progress = document.getElementById(`${sectionId}-progress`);
            const count = document.getElementById(`${sectionId}-count`);
            const currentProgress = parseInt(progress.value) || 0;
            const newProgress = Math.min(currentProgress + parseInt(amount) / 10, 100);
            progress.value = newProgress;
            count.textContent = `${Math.round(newProgress)}%`;
        }
    </script>
</body>
</html>