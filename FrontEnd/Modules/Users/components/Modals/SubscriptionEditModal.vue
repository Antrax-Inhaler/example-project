<script lang="ts">
import { useProcessApiResponse } from '#CommonJs/Communication/Composables/UseProcessApiResponse'
import { useEventBus } from '#IoC/Composables/useEventBus'
import { createSubscription, updateSubscription, getSubscriptionById } from '#IoC/Services/SubscriptionService'
import { IAlert } from '#Modules/Alerts/Contracts/IAlert'
import Modal from '#Modules/CommonVue/Modal/Modal.vue'
import { ErrorMessage, Field, Form } from 'vee-validate'
import { defineComponent, ref, toRef, watch } from 'vue'
import * as yup from 'yup'

export default defineComponent({
    components: {
        Modal,
        'vee-form': Form,
        Field,
        ErrorMessage
    },

    props: {
        showSubscriptionEdit: {
            type: Boolean,
            default: false
        },
        subscriptionId: {
            type: Number,
            default: undefined
        },
        subscriptionIndex: {
            type: Number,
            default: undefined
        }
    },

    emits: ['closed', 'subscriptions-updated', 'subscriptions-created'],

    setup(props, { emit }) {
        const subscriptionId = toRef(props, 'subscriptionId')
        const title = subscriptionId.value ? 'Edit Subscription' : 'Add Subscription'
        const formRef = ref()

        const subscription = ref({
            name: '',
            price: 0,
            currency: 'USD',
            interval: 'monthly',
            active: true,
            description: ''
        })

        const savingSubscription = ref(false)

        const subscriptionSchema = yup.object({
            name: yup.string().required('Name is required').max(255, 'Name must be less than 255 characters'),
            price: yup.number().required('Price is required').min(0, 'Price must be greater than or equal to 0'),
            currency: yup.string().required('Currency is required').length(3, 'Currency must be 3 characters'),
            interval: yup.string().required('Interval is required').oneOf(['monthly', 'yearly', 'quarterly']),
            active: yup.boolean(),
            description: yup.string().nullable()
        })

        const { formMessage, processApiResponseMessage } = useProcessApiResponse()
        const _processApiResponseMessage = processApiResponseMessage(formMessage, formRef)

        function isApiError(apiResponse: any): boolean {
            try {
                return !!apiResponse.error
            } catch {
                return false
            }
        }

        async function loadSubscription() {
            if (!subscriptionId.value) return

            const apiResponse = await getSubscriptionById(subscriptionId.value)

            try {
                _processApiResponseMessage(apiResponse)
            } catch { /* no error, continue */ }

            if (!apiResponse.data) return

            subscription.value = {
                name: apiResponse.data.name || '',
                price: parseFloat(apiResponse.data.price as any) || 0,
                currency: apiResponse.data.currency || 'USD',
                interval: apiResponse.data.interval || 'monthly',
                active: apiResponse.data.active !== undefined ? apiResponse.data.active : true,
                description: apiResponse.data.description || ''
            }
        }

        watch(() => props.showSubscriptionEdit, async (isOpen) => {
            if (isOpen && subscriptionId.value) {
                await loadSubscription()
            } else if (isOpen && !subscriptionId.value) {
                subscription.value = {
                    name: '',
                    price: 0,
                    currency: 'USD',
                    interval: 'monthly',
                    active: true,
                    description: ''
                }
                formRef.value?.resetForm()
            }
        }, { immediate: true })

        async function modalConfirm() {
            const isValid = await formRef.value?.validate()
            if (!isValid) return

            savingSubscription.value = true

            const dataToSave = {
                name: subscription.value.name,
                price: subscription.value.price.toString(),
                currency: subscription.value.currency,
                interval: subscription.value.interval,
                active: subscription.value.active,
                description: subscription.value.description || null
            }

            const apiResponse = subscriptionId.value
                ? await updateSubscription(subscriptionId.value, dataToSave)
                : await createSubscription(dataToSave)

            let responseMessage
            try {
                responseMessage = _processApiResponseMessage(apiResponse)
            } catch { /* success, no error object */ }

            if (isApiError(apiResponse)) {
                savingSubscription.value = false
                return
            }

            const eventBus = useEventBus<IAlert>('alert/userMessage')
            eventBus.emit({
                type: 'success',
                message: responseMessage?.value?.message || `Subscription ${subscriptionId.value ? 'updated' : 'created'} successfully`
            })

            savingSubscription.value = false
            emit(subscriptionId.value ? 'subscriptions-updated' : 'subscriptions-created', subscriptionId.value)
            emit('closed')
        }

        function handleClose() {
            emit('closed')
        }

        return {
            title,
            subscription,
            subscriptionSchema,
            savingSubscription,
            modalConfirm,
            handleClose,
            formRef,
            formMessage
        }
    }
})
</script>

<template>
    <modal
        modal-size="medium"
        :title="title"
        :is-scrollable="true"
        confirm-button-text="Save Subscription"
        :is-loading="savingSubscription"
        @close="handleClose"
        @confirm="modalConfirm"
    >
        <vee-form
            ref="formRef"
            v-loading="savingSubscription"
            :validation-schema="subscriptionSchema"
            as="div"
            class="form"
        >
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="name" class="mb-2">Name *</label>
                    <Field
                        id="name"
                        v-model="subscription.name"
                        class="form-control"
                        name="name"
                        placeholder="Subscription Name"
                    />
                    <ErrorMessage class="text-danger" name="name" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="price" class="mb-2">Price *</label>
                    <Field
                        id="price"
                        v-model="subscription.price"
                        type="number"
                        step="0.01"
                        class="form-control"
                        name="price"
                        placeholder="0.00"
                    />
                    <ErrorMessage class="text-danger" name="price" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="currency" class="mb-2">Currency *</label>
                    <Field
                        id="currency"
                        v-model="subscription.currency"
                        class="form-control"
                        name="currency"
                        as="select"
                    >
                        <option value="USD">USD</option>
                        <option value="EUR">EUR</option>
                        <option value="GBP">GBP</option>
                        <option value="JPY">JPY</option>
                        <option value="CAD">CAD</option>
                        <option value="AUD">AUD</option>
                    </Field>
                    <ErrorMessage class="text-danger" name="currency" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="interval" class="mb-2">Interval *</label>
                    <Field
                        id="interval"
                        v-model="subscription.interval"
                        class="form-control"
                        name="interval"
                        as="select"
                    >
                        <option value="monthly">Monthly</option>
                        <option value="quarterly">Quarterly</option>
                        <option value="yearly">Yearly</option>
                    </Field>
                    <ErrorMessage class="text-danger" name="interval" />
                </div>
                <div class="col-md-6 mb-3">
                    <label for="active" class="mb-2 d-block">Active</label>
                    <Field
                        id="active"
                        v-model="subscription.active"
                        name="active"
                        type="checkbox"
                        class="form-check-input"
                    />
                    <ErrorMessage class="text-danger" name="active" />
                </div>
            </div>

            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="description" class="mb-2">Description</label>
                    <Field
                        id="description"
                        v-model="subscription.description"
                        class="form-control"
                        name="description"
                        as="textarea"
                        rows="3"
                        placeholder="Subscription description"
                    />
                    <ErrorMessage class="text-danger" name="description" />
                </div>
            </div>
        </vee-form>

        <template v-if="formMessage.message" #footer-message>
            <div
                class="d-block text-white pt-2 pb-2 px-5 text-center rounded"
                :class="{
                    'bg-danger': formMessage.error,
                    'bg-success': !formMessage.error
                }"
            >
                {{ formMessage.message }}
            </div>
        </template>
    </modal>
</template>