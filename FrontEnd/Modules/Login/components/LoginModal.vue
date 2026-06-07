<script lang="ts">
import { defineComponent, onBeforeUnmount, onMounted, reactive } from 'vue'

function useModal (emit)
{
    function closeModal (e) {
        if (e.target.classList.contains('modal')) {
            // @TODO: confirm for verify and password reset dialog before closing
            emit('close')
        }
    }

    return { closeModal }
}


export default defineComponent({

    props: {
        hasAdditionalContent: {
            type: Boolean,
            default: false,
        },

        title: {
            type: String,
            default: "Let's Get Started"
        },

        subTitle: {
            type: String,
            default: 'Sign in to continue'
        },
    },

    emits: ['close'],

    setup (props, { emit })
    {
        const showAnimation = reactive({
            show: false,
            none: true
        })

        const { closeModal } = useModal(emit)

        onMounted(() => {
            showAnimation.none = false

            // delay display none for 300 milliseconds
            const timer = setTimeout(() => {
                showAnimation.show = true
                clearTimeout(timer)
            }, 0)
        })

        onBeforeUnmount(() => {
            showAnimation.show = false

            // delay display none for 300 milliseconds
            const timer = setTimeout(() => {
                showAnimation.none = true
                clearTimeout(timer)
            }, 300)
        })

        return {
            props, showAnimation, closeModal,
        }
    },
})
</script>

<template>
    <teleport to="#app">
        <div
            class="modal fade"
            :class="{ 'd-none' : showAnimation.none, 'show': showAnimation.show }"
            tabindex="-1"
            aria-labelledby="standard-modalLabel"
            aria-modal="true"
            role="dialog"
            @click="closeModal"
        >
            <div class="modal-dialog flex-fill d-flex standard" :class="{ 'modal-lg' : props.hasAdditionalContent }">
                <div class="modal-content rounded">
                    <div class="modal-body flex-grow-1">
                        <div class="container">
                            <div class="row">
                                <div v-if="props.hasAdditionalContent" class="col-md-6">
                                    <slot name="additional-content"></slot>
                                </div>

                                <div
                                    class="col-md-6 d-flex justify-content-center"
                                    :class="{ 'col-md-12' : !props.hasAdditionalContent }"
                                >
                                    <div class="box box-body p-20 mb-0">
                                        <div class="content-top-agile text-center pb-0 pt-20">
                                            <h3 class="text-primary">
                                                {{ props.title }}
                                            </h3>
                                            <p class="mb-0">
                                                {{ props.subTitle }}
                                            </p>
                                        </div>

                                        <slot></slot>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- modal content end -->
            </div>
        <!-- modal dialog end -->
        </div>
    </teleport>
</template>

<style lang="scss" scoped>
    @import "#SCSS/Public/Settings";
    @import "#Bootstrap/_modal";

    .modal {
        background-color: rgba($black, 0.5);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
</style>
