<template>
  <div class="container mt-4">
    <h2>Прикреплённые файлы</h2>

    <form @submit.prevent="uploadFile" class="mb-3">
      <input type="file" @change="handleFileChange" class="form-control mb-2" required>
      <button class="btn btn-primary" :disabled="uploading">Загрузить</button>
    </form>

    <ul class="list-group">
      <li v-for="file in files" :key="file.id" class="list-group-item">
        <a :href="file.url" target="_blank">{{ file.original_name }}</a>
      </li>
    </ul>
  </div>
</template>

<script>
import axios from 'axios'

export default {
  data() {
    return {
      files: [],
      file: null,
      uploading: false,
    }
  },
  methods: {
    handleFileChange(e) {
      this.file = e.target.files[0]
    },
    async uploadFile() {
      if (!this.file) return
      this.uploading = true

      const formData = new FormData()
      formData.append('file', this.file)

      try {
        const response = await axios.post('/api/attachments', formData)
        this.files.unshift(response.data)
        this.file = null
      } catch (err) {
        alert('Ошибка при загрузке файла')
      } finally {
        this.uploading = false
      }
    },
    async fetchFiles() {
      try {
        const response = await axios.get('/api/attachments')
        this.files = response.data
      } catch (err) {
        alert('Ошибка при получении списка файлов')
      }
    },
  },
  mounted() {
    this.fetchFiles()
  }
}
</script>
