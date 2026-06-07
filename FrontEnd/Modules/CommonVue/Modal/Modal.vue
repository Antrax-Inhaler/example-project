<script lang="ts">
import { defineComponent, ref, toRef } from 'vue'
import { IAssocBoolean } from '#CommonJs/Types/Associative types'
import LoadingIcon from '#Modules/CommonVue/Feedback/LoadingIcon.vue'


function useModalButtons (emit)
{
    function close () {
        emit('close')
    }

    function confirm () {
        emit('confirm')
    }

    return {
        close, confirm
    }
}

function useModalSize (modalSize = 'large', isScrollable = false)
{
    const modalSizes = {
        large: { 'modal-lg': true },
        small: { 'modal-sm': true },
        fullScreen: { 'modal-fullscreen': true },
        fullWidth: { 'modal-full-width': true },
    }

    const sizeClasses = ref < IAssocBoolean > (modalSizes[modalSize] || {})

    if (isScrollable) {
        sizeClasses.value['modal-dialog-scrollable'] = true
    }

    return {
        sizeClasses,
    }
}


export default defineComponent({
    components: {
        LoadingIcon
    },

    props: {
        confirmButtonText: {
            type: String,
            default: 'Confirm',
        },

        showConfirm: {
            type: Boolean,
            default: true
        },

        modalSize: {
            type: String,
            default: 'standard',
        },

        isScrollable: {
            type: Boolean,
            default: false,
        },

        title: {
            type: String,
            default: '',
        },

        isDisabled: {
            type: Boolean,
            default: false
        },

        isLoading: {
            type: Boolean,
            default: false
        },

        showFooter: {
            type: Boolean,
            default: true
        }
    },

    emits: ['close', 'confirm'],

    setup (props, { emit })
    {
        const modalSizeRef = toRef(props, 'modalSize')
        const isScrollable = toRef(props, 'isScrollable')
        const { sizeClasses } = useModalSize(modalSizeRef.value, isScrollable.value)
        const { close, confirm } = useModalButtons(emit)

        return {
            sizeClasses,
            close, confirm,
        }
    },
})
</script>

<template>
  <teleport to="#app">
    <div
      class="modal fade show"
      role="dialog"
    >
      <div class="modal-dialog flex-fill d-flex standard" :class="sizeClasses">
        <div class="modal-content rounded">
          <div class="modal-header">
            <h4 id="standard-modalLabel" class="modal-title">
              {{ title }}
              <slot name="title"></slot>
            </h4>
            <button
              type="button"
              class="btn-close"
              data-bs-dismiss="modal"
              aria-label="Close"
              @click="close"
            ></button>
          </div>
          <div class="modal-body">
            <slot></slot>
          </div>
          <div v-if="showFooter" class="modal-footer">
            <div class="footer-message">
              <slot name="footer-message" ></slot>
            </div>

            <div class="modal-buttons">
              <button
                type="button"
                class="btn btn-light me-2"
                data-bs-dismiss="modal"
                :disabled="isLoading"
                @click="close"
              >
                Close
              </button>
              <button
                v-if="showConfirm" type="button"
                class="btn btn-success" :disabled="isDisabled"
                @click="confirm"
              >
                <span v-if="!isLoading">{{ confirmButtonText }}</span>
                <loading-icon
                  v-else
                  fill="#fff"
                  stroke="#fff"
                />
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>
  </teleport>
</template>

<style lang="scss" scoped>
@import "#SCSS/Public/Settings.scss";
@import "#Bootstrap/_modal.scss";

.modal {
    background-color: rgba(0,0,0, 0.3);
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
}

.btn-success {
    min-width: 80px;
}
</style>
