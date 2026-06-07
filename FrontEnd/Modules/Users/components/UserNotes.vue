<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getUserNotes, addUserNote, IUserNote } from '#IoC/Services/NotesService'

export default defineComponent({
    name: 'UserNotes',

    props: {
        userId: {
            type: Number,
            required: true,
        },
    },

    setup(props) {
        const notes      = ref<IUserNote[]>([])
        const newBody    = ref('')
        const loading    = ref(false)
        const submitting = ref(false)
        const error      = ref<string | null>(null)

        async function loadNotes() {
            loading.value = true
            error.value   = null
            try {
                const res = await getUserNotes(props.userId)
                if (res.data) {
                    notes.value = res.data
                } else {
                    error.value = res.message || 'Failed to load notes.'
                }
            } catch (e) {
                error.value = 'Failed to load notes.'
            }
            loading.value = false
        }

        async function saveNote() {
            const body = newBody.value.trim()
            if (!body) {
                ElMessage.warning('Note cannot be empty.')
                return
            }
            submitting.value = true
            try {
                const res = await addUserNote(props.userId, body)
                if (res.data) {
                    notes.value.unshift(res.data)
                    newBody.value = ''
                    ElMessage.success('Note added.')
                } else {
                    ElMessage.error(res.message || 'Failed to save note.')
                }
            } catch (e) {
                ElMessage.error('Failed to save note.')
            }
            submitting.value = false
        }

        function formatDate(iso: string): string {
            return new Date(iso).toLocaleString()
        }

        onMounted(loadNotes)

        return { notes, newBody, loading, submitting, error, saveNote, formatDate }
    },
})
</script>

<template>
    <div class="user-notes-panel">
        <div class="mb-4">
            <el-input
                v-model="newBody"
                type="textarea"
                :rows="3"
                placeholder="Write an internal note..."
                :disabled="submitting"
                maxlength="5000"
                show-word-limit
            />
            <div class="mt-2 text-end">
                <el-button
                    type="primary"
                    size="small"
                    :loading="submitting"
                    @click="saveNote"
                >
                    Add Note
                </el-button>
            </div>
        </div>

        <div v-if="error" class="alert alert-danger">{{ error }}</div>

        <div v-if="loading" class="text-center text-muted py-4">Loading notes...</div>

        <div v-else-if="!notes.length" class="text-muted text-center py-4">No notes yet.</div>

        <div v-else class="notes-list">
            <div
                v-for="note in notes"
                :key="note.id"
                class="note-item border rounded p-3 mb-2"
            >
                <div class="note-meta text-muted small mb-1">
                    {{ formatDate(note.createdAt) }}
                </div>
                <div class="note-body" style="white-space: pre-wrap;">{{ note.body }}</div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.note-item { background: #fafafa; }
.note-item:hover { background: #f3f3f3; }
.note-body { font-size: 0.95rem; line-height: 1.5; }
</style>