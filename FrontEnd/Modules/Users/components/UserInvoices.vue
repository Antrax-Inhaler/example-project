<template>
    <div class="text-center p-5">
        <el-empty description="No invoices yet">
            <template #extra>
                <el-button type="primary" @click="refresh">Refresh</el-button>
            </template>
        </el-empty>
    </div>
</template>

<script lang="ts">
import { defineComponent } from 'vue'

export default defineComponent({
    props: {
        userId: {
            type: Number,
            default: null
        }
    },
    emits: [],
    setup(props) {
        function refresh() {
            console.log('Refresh invoices for user:', props.userId)
        }

        return { refresh }
    }
})
</script>