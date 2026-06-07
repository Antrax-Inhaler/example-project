<script lang="ts">
import { useEventBus } from '@vueuse/core'
import { defineComponent, PropType, toRef } from 'vue'
import { IShowLogin } from '#Modules/Graphics/Contracts/IShowLogin'
import { IAssocAny } from '#CommonJs/Types/Associative types';

export default defineComponent({
    props: {
        title: {
            type: String,
            default: 'Login'
        },
        content: {
            type: String,
            default: 'Please login'
        },
        width: {
            type: Number,
            default: 200
        },
        stayOnPage: {
            type: Boolean,
            default: true
        },
        queryString: {
            type: Object as PropType<IAssocAny>,
            required: false,
            default: {}
        }
    },

    setup (props) {
        const stayOnPageRef = toRef(props, 'stayOnPage')
        const queryStringRef = toRef(props, 'queryString')

        function showLogin () {
            const eventBus = useEventBus < IShowLogin > ('topbar/show-login')

            eventBus.emit({
                stayOnPage: stayOnPageRef.value,
                queryString: queryStringRef.value
            })
        }

        return {
            showLogin
        }
    }
})
</script>
<template>
  <div>
    <client-only>
      <el-popover
        placement="top" :title="title"
        :width="width"
      >
        <div class="theme-primary">
          <div>{{ content }}</div>
          <div class="text-end">
            <button class="btn btn-sm btn-primary" @click="showLogin">Login</button>
          </div>
        </div>
        <template #reference>
          <slot></slot>
        </template>
      </el-popover>
    </client-only>
  </div>
</template>
