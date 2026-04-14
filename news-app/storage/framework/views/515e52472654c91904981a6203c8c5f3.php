<!DOCTYPE html>
<html lang="ar">
<head>
    <meta charset="UTF-8">
    <title>أخبار الجامعة</title>

    <script src="https://unpkg.com/vue@3/dist/vue.global.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>

    <style>
        body {
            font-family: Arial;
            background: #f5f6fa;
            margin: 0;
            padding: 20px;
            direction: rtl;
        }

        #app {
            max-width: 900px;
            margin: auto;
        }

        h1 {
            text-align: center;
            margin-bottom: 25px;
            color: #2c3e50;
        }

        .card {
            background: white;
            padding: 15px;
            margin-bottom: 18px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            transition: 0.2s;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .news-img {
            width: 100%;
            height: 220px;
            object-fit: cover;
            border-radius: 10px;
            margin-bottom: 10px;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 10px;
        }

        .desc {
            color: #444;
            line-height: 1.7;
            white-space: pre-line;
        }

        .btn {
            display: inline-block;
            margin-top: 12px;
            padding: 8px 14px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background: #0f2a6d;
        }
    </style>
</head>

<body>

<div id="app">

    <h1>أخبار الجامعة</h1>

    <div v-for="(item, index) in news" :key="index" class="card">

        <!-- الصورة -->
        <img v-if="item.image"
             :src="'https://www.ucas.edu.ps/' + item.image"
             class="news-img">

        <!-- العنوان -->
        <h3 class="title">
            [[ item.title ]]
        </h3>

        <!-- الملخص -->
        <p class="desc">
            [[ item.summry ]]
        </p>

        <!-- زر التفاصيل -->
        <a :href="item.details" target="_blank" class="btn">
            اقرأ التفاصيل
        </a>

    </div>

</div>

<script>
const { createApp } = Vue;

createApp({
    data() {
        return {
            news: []
        }
    },

    delimiters: ['[[', ']]'],

    mounted() {
        axios.get('/get-news')
            .then(res => {
                this.news = res.data;
            })
            .catch(err => {
                console.log(err);
            });
    }
}).mount('#app');
</script>

</body>
</html><?php /**PATH C:\xampp\htdocs\news-app\resources\views/welcome.blade.php ENDPATH**/ ?>