<script lang="ts">
import { defineComponent, ref, onMounted } from 'vue'
import { ElMessage } from 'element-plus'
import { getUserNotes, createUserNote, IUserNote } from '#IoC/Services/NotesService'

export default defineComponent({
    name: 'UserNotesPanel',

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
                if (!res.error && res.data) {
                    notes.value = res.data
                } else {
                    error.value = res.message || 'Failed to load notes.'
                }
            } catch (e: any) {
                error.value = e.message || 'Unexpected error.'
            } finally {
                loading.value = false
            }
        }

        async function submitNote() {
            const body = newBody.value.trim()
            if (!body) {
                ElMessage.warning('Note cannot be empty.')
                return
            }
            submitting.value = true
            try {
                const res = await createUserNote(props.userId, body)
                if (!res.error && res.data) {
                    notes.value.unshift(res.data)   // prepend — newest first
                    newBody.value = ''
                    ElMessage.success('Note added.')
                } else {
                    ElMessage.error(res.message || 'Failed to save note.')
                }
            } catch (e: any) {
                ElMessage.error(e.message || 'Unexpected error.')
            } finally {
                submitting.value = false
            }
        }

        function formatDate(iso: string): string {
            return new Date(iso).toLocaleString()
        }

        onMounted(loadNotes)

        return { notes, newBody, loading, submitting, error, submitNote, formatDate }
    },
})
</script>

<template>
    <div class="user-notes-panel">
        <h5 class="mb-3">Admin Notes</h5>

        <!-- Add note -->
        <div class="mb-4">
            <el-input
                v-model="newBody"
                type="textarea"
                :rows="3"
                placeholder="Write an internal note…"
                :disabled="submitting"
                maxlength="5000"
                show-word-limit
            />
            <div class="mt-2 text-end">
                <el-button
                    type="primary"
                    size="small"
                    :loading="submitting"
                    @click="submitNote"
                >
                    Add Note
                </el-button>
            </div>
        </div>

        <!-- Error -->
        <div v-if="error" class="alert alert-danger">{{ error }}</div>

        <!-- Loading skeleton -->
        <div v-if="loading" class="text-center text-muted py-4">
            <span>Loading notes…</span>
        </div>

        <!-- Empty state -->
        <div v-else-if="!notes.length" class="text-muted text-center py-4">
            No notes yet.
        </div>

        <!-- Notes list -->
        <div v-else class="notes-list">
            <div
                v-for="note in notes"
                :key="note.id"
                class="note-item border rounded p-3 mb-2"
            >
                <div class="note-meta text-muted small mb-1">
                    {{ formatDate(note.createdAt) }}
                    <span class="ms-2 text-secondary">(author #{{ note.authorId }})</span>
                </div>
                <div class="note-body" style="white-space: pre-wrap;">{{ note.body }}</div>
            </div>
        </div>
    </div>
</template>

<style scoped>
.user-notes-panel {
    padding: 16px 0;
}
.note-item {
    background: #fafafa;
    transition: background 0.15s;
}
.note-item:hover {
    background: #f3f3f3;
}
.note-body {
    font-size: 0.95rem;
    line-height: 1.5;
}
</style>