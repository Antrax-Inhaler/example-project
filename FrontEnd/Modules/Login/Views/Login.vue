<script lang="ts">
import 'element-plus/theme-chalk/src/base.scss'
import 'element-plus/theme-chalk/src/loading.scss'
import { defineAsyncComponent, defineComponent, PropType, Ref, ref, toRef, watch } from 'vue'
import { IAssocAny } from '#CommonJs/Types/Associative types'
import AdditionalContent from '../components/AdditionalContent.vue'
import Login from '../components/Login.vue'
import LoginModal from '../components/LoginModal.vue'
import Register from '../components/Register.vue'

const titleStrings = {
    'login': {
        title: "Let's Get Started",
        subTitle: 'Sign in to continue',
        extraContent: true
    },
    'register': {
        title: 'Create an Account',
        subTitle: 'Fill up your information',
        extraContent: false
    },
    'verify-account': {
        title: 'Account Verification',
        subTitle: "Please, enter the code we've sent you",
        extraContent: false
    },
    'forgot-password': {
        title: 'Account Recovery',
        subTitle: 'We will send you an email',
        extraContent: false
    },
    'reset-password': {
        title: 'Password Reset',
        subTitle: 'Set your new password',
        extraContent: false
    }
}


export default defineComponent({

    components: {
        'login-modal': LoginModal,
        'addtional-content': AdditionalContent,
        'login': Login,
        'register': Register,
        'verify-account': defineAsyncComponent(() => import('../components/Verification.vue')),
        'forgot-password': defineAsyncComponent(() => import('../components/ForgotPasswordForm.vue')),
        'reset-password': defineAsyncComponent(() => import('../components/ResetPassword.vue')),
    },

    props: {
        currentTab: {
            type: String,
            default: 'login'
        },

        stayOnPage: {
            type: Boolean,
            default: () => { return false }
        },

        queries: {
            type: Object as PropType<IAssocAny>,
            default: () => { return {} }
        }
    },

    emits: ['close'],

    setup (props, { emit })
    {
        const tab: Ref<string> = toRef(props, 'currentTab')
        const title = ref<string>("Let's Get Started")
        const subTitle = ref<string>('Sign in to continue')
        const extraContent = ref<boolean>(false)
        const email = ref<string>('')

        const setValue = () => {
            title.value = titleStrings[tab.value].title
            subTitle.value = titleStrings[tab.value].subTitle
            extraContent.value = titleStrings[tab.value].extraContent
        }

        // show modal on tab change
        if (props.currentTab) {
            setValue()
        }

        watch(() => props.currentTab, () => {
            setValue()
        })

        function closeModal () {
            window.location.hash = ''
            emit('close')
        }

        function openOtherTab ({ tab: _tab, email: _email }) {
            email.value = _email
            tab.value = _tab
            setValue()
        }


        return {
            tab, title, subTitle, extraContent, email,
            closeModal, openOtherTab
        }
    }
})
</script>

<template>
    <login-modal
        :has-additional-content="extraContent"
        :title="title"
        :sub-title="subTitle"
        @close="closeModal"
    >
        <template #additional-content>
            <addtional-content/>
        </template>

        <component
            :is="tab"
            :email="email"
            :stay-on-page="stayOnPage"
            :queries="queries"
            @open-other-tab="openOtherTab"
            @close="closeModal"
        />
    </login-modal>
</template>
