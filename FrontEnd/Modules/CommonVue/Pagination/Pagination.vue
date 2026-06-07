<script lang="ts" setup>
    import { IPagination } from '#CommonJs/Pagination/Contracts/IPagination'
    import { PropType } from 'vue';
    import { ChevronsLeft, ChevronsRight } from 'lucide-vue-next'


    const { pagination, title } = defineProps({
      pagination: {
        type: Object as PropType<IPagination>,
        required: true,
      },

      title: {
        type: String,
      }
    })

    const emit = defineEmits(['pagination-changed'])

    const pageNumbers: Array<number> = []

    const totalPages = pagination?.totalPages ? pagination?.totalPages : 1;

    for (let index = 1; index <= totalPages; index++) {
        pageNumbers.push(index)
    }

</script>


<template>
  <div>
    <div v-if="pagination"
         :class="`d-flex align-items-center w-full ${title ? 'justify-content-between' : 'justify-content-center'}`">
      <p v-if="title">
        Showing&nbsp;
        {{ title ? title?.toLocaleLowerCase() : 'results' }} {{ pagination.showingFrom }} to&nbsp;
        {{ pagination.showingTo }} of&nbsp;
        {{ pagination.total }}
      </p>

      <nav class="paginate">
        <ul class="pagination justify-content-center">
          <li class="page-item disabled">
            <a
              :class="`page-link ${pagination.isFirstPage ? 'disabled' : ''}`"
              @click="() => emit('pagination-changed', pagination.page - 1, pagination.perPage)"
              href="#"
            >
              <ChevronsLeft/>
            </a>
          </li>
          <li v-for="(pageNumber, i) in pageNumbers" :key="`paginate-${i}`" class="page-item">
            <a @click="() => emit('pagination-changed', pageNumber, pagination.perPage)" class="page-link"
               href="#">{{ pageNumber }}</a>
          </li>
          <li class="page-item">
            <a
              :class="`page-link ${pagination.page >= pagination.totalPages ? ' disabled' : ''}`"
              @click="() => emit('pagination-changed', pagination.page + 1, pagination.perPage)"
              href="#"
            >
              <ChevronsRight/>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </div>
</template>
