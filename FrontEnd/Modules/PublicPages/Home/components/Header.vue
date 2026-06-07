<script lang="ts" setup>
    import { Search } from '@element-plus/icons-vue'
    import { ref } from 'vue'
    import { useRouter } from 'vue-router'

    const category = ref('photo')
    const categories = ref<string[]>(['photo'])

    function useSearchGraphics () {
        const searchKey = ref < string | null > (null)
        const router = useRouter()

        function searchGraphics () {
            if (!searchKey.value) return

            router.push({ name: 'Gallery', query: { keyword: searchKey.value, category: category.value  } })
        }

        return { searchKey, searchGraphics }
    }

    const { searchKey, searchGraphics } = useSearchGraphics()
</script>

<template>
  <section class="home__header">
    <div class="container home__header--container">
      <h1 class="home__header--title">Need inspiration? Discover thousands of designs all in one place</h1>

      <form class="home__header--form" @submit.prevent="searchGraphics">
        <el-input
          v-model="searchKey"
          placeholder="Search photos..."
          class="input-with-select"
        >
          <template #prepend>
            <client-only>
              <el-select v-model="category" placeholder="Select">
                <el-option v-for="(category, i) in categories" :key="`dropdown-${i}`" :label="category"
                           :value="category"/>
              </el-select>
            </client-only>
          </template>
          <template #append>
            <el-button native-type="submit" :icon="Search"/>
          </template>
        </el-input>
      </form>
    </div>
  </section>
</template>
