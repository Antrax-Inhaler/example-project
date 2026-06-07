<script lang="ts">
import { defineComponent, ref } from 'vue'
import CancelIcon from '#Icons/regular/xmark-regular.svg'
import CheckIcon from '#Icons/solid/check-solid.svg'

export default defineComponent({
    props: {
        buttonIcon: {
            type: Object as PropType<Component>,
            default: null,
        },

        question: {
            type: String,
            required: true
        },

        buttonClasses: {
            type: String,
            default: ''
        },

        buttonTitle: {
            type: String,
            default: ''
        },

        confirmClasses: {
            type: String,
            default: ''
        },
    },

    emits: ['confirmed', 'cancel'],

    setup (props, { emit, slots })
    {
        const confirmShowed = ref(false)

        function buttonClick () {
            confirmShowed.value = true
        }

        function confirm () {
            confirmShowed.value = false
            emit('confirmed')
        }

        function cancel () {
            confirmShowed.value = false
            emit('cancel')
        }

        return {
            confirmShowed,
            buttonText: slots.buttonText,

            CheckIcon, CancelIcon,

            buttonClick,
            confirm,
            cancel
        }
    }
})
</script>

<template>
    <div class="button-confirm">
        <div :class="buttonClasses" :title="buttonTitle" type="button" @click.prevent="buttonClick()">
            <FAIcon v-if="buttonIcon" :icon="buttonIcon" :title="buttonTitle" />
            <span v-if="buttonText">
                <slot name="buttonText"></slot>
            </span>
        </div>

        <div v-if="confirmShowed" class="confirmButtons" :class="confirmClasses">
            <span>{{ question }}</span>
            <div class="d-flex justify-content-center mt-2">
                <div class="p-2">
                    <button class="btn btn-success btn-sm btnConfirm waves-effect waves-light" title="Confirm" type="button" @click.prevent="confirm()">
                        <FAIcon :icon="CheckIcon" /> Yes
                    </button>
                </div>
                <div class="p-2">
                    <button class="btn btn-danger btn-sm btnCancel waves-effect waves-light" title="Cancel" type="button" @click.prevent="cancel()">
                        <FAIcon :icon="CancelIcon" /> No
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>


<style lang="scss" scoped>
    .button-confirm {
        position: relative;
        display: inline-block;
    }

    .confirmButtons {
        position: absolute;
        z-index: 1000;
        right: 40px;
        bottom: 5px;
        padding: 10px 10px;
        border: 2px solid #ddd;
        border-radius: 10px;
        text-align: center;
        min-width: 200px;
        background-color: white;
        display: inline-block;
    }

</style>

