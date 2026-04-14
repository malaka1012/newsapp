<template>
  <div style="padding:20px; font-family: Arial;">
    <h1>أخبار الجامعة</h1>

    <div v-for="(item, index) in news" :key="index"
         style="border:1px solid #ddd; margin:10px; padding:10px; border-radius:8px">

      <h3>{{ item.title }}</h3>

      <p v-html="item.description"></p>

    </div>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      news: []
    }
  },
  mounted() {
    axios.get('/get-news')
      .then(res => {
        this.news = res.data
      })
      .catch(err => {
        console.log(err)
      })
  }
}
</script>