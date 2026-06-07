<script lang="ts">
import { computed, defineComponent } from 'vue'
import { useRoute } from 'vue-router'


export default defineComponent({

    setup ()
    {
        const route = useRoute()

        return {
            title: computed(() => route.matched[0].name)
        }
    }

})

</script>

<template>
  <div class="content-page">
    <div class="content">
      <div class="container-fluid">
        <div class="row">
          <div class="col-12">
            <div class="page-title-box">
              <h4 class="page-title">{{ title }}</h4>
            </div>
          </div>
        </div>

        <router-view v-slot="{ Component }">
          <Suspense>
            <div class="row">
              <div class="col-12">
                <div class="card card-body">
                  <component :is="Component" />
                </div>
              </div>
            </div>
          </Suspense>
        </router-view>
      </div>
    </div>
  </div>
</template>
