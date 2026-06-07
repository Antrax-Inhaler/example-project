<script lang="ts">
import { defineComponent } from 'vue'
import { createToken } from '#IoC/Services/AuthService'


export default defineComponent({
    async setup ()
    {
        async function generateToken () {
            // eslint-disable-next-line @typescript-eslint/no-unused-vars
            const tokenData = await createToken()
        }

        return {
            generateToken
        }
    },
})
</script>


<template>
  <div>
    <button class="btn btn-primary" type="button" @click="generateToken">Generate bearer token</button>
  </div>
</template>
