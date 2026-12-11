import { defineStore } from "pinia"
import { ref, computed } from "vue"
import activityApi, { type ActivityData, type CreateActivityPayload } from "./api/activity.api"
import noteApi, { type NoteData } from "./api/note.api"
import { seedActivities } from "./data"

function normalizeActivity(a: ActivityData): ActivityData {
  return {
    ...a,
    activity_type: Array.isArray(a.activity_type) ? a.activity_type : [],
  }
}

export const useActivityStore = defineStore("activity", () => {
  const activities = ref<ActivityData[]>([])
  const loading = ref(false)
  const saving = ref(false)
  const error = ref<string | null>(null)
  const notes = ref<Record<number, NoteData[]>>({})
  const notesLoading = ref(false)

  const getNotesByActivityId = computed(() => (id: number) => {
    return notes.value[id] || []
  })

  async function loadNotes(activityId: number): Promise<void> {
    notesLoading.value = true
    try {
      const result = await noteApi.getAll(activityId)
      notes.value[activityId] = result
    } catch {
      notes.value[activityId] = notes.value[activityId] || []
    } finally {
      notesLoading.value = false
    }
  }

  async function addNote(activityId: number, content: string, userName: string): Promise<NoteData | null> {
    try {
      const created = await noteApi.create(activityId, content)
      if (!notes.value[activityId]) notes.value[activityId] = []
      notes.value[activityId].unshift(created)
      return created
    } catch {
      return null
    }
  }

  async function updateNote(activityId: number, noteDbId: number, newContent: string): Promise<NoteData | null> {
    try {
      const updated = await noteApi.update(noteDbId, newContent)
      const list = notes.value[activityId]
      if (list) {
        const idx = list.findIndex(n => n.id === noteDbId)
        if (idx !== -1) list[idx] = updated
      }
      return updated
    } catch {
      return null
    }
  }

  async function deleteNote(activityId: number, noteDbId: number): Promise<boolean> {
    try {
      await noteApi.remove(noteDbId)
      const list = notes.value[activityId]
      if (list) notes.value[activityId] = list.filter(n => n.id !== noteDbId)
      return true
    } catch {
      return false
    }
  }

  const pagination = ref({
    currentPage: 1,
    perPage: 20,
    total: 0,
    lastPage: 1,
  })

  async function loadActivities(page = 1): Promise<void> {
    loading.value = true
    error.value = null
    try {
      const result = await activityApi.getAll(page, pagination.value.perPage)
      activities.value = result.items.map(normalizeActivity)
      pagination.value = {
        currentPage: result.pagination.currentPage,
        perPage: result.pagination.perPage,
        total: result.pagination.total,
        lastPage: result.pagination.lastPage,
      }
    } catch (err: any) {
      const message = err?.message || "Failed to load activities. Please check your connection."
      error.value = message
    } finally {
      loading.value = false
    }
  }

  async function createActivity(payload: CreateActivityPayload): Promise<boolean> {
    saving.value = true
    error.value = null
    try {
      const created = await activityApi.create(payload)
      activities.value.unshift(normalizeActivity(created))
      return true
    } catch (err: any) {
      const errData = err?.data
      let message = errData?.message || err?.message || "Failed to create activity. Please try again."
      if (errData?.errors) {
        const details = Object.values(errData.errors).flat().join("; ")
        message += `: ${details}`
      }
      error.value = message
      return false
    } finally {
      saving.value = false
    }
  }

  async function updateActivity(id: number, payload: CreateActivityPayload): Promise<boolean> {
    saving.value = true
    error.value = null

    try {
      const updated = await activityApi.update(id, payload)
      const index = activities.value.findIndex((a) => a.id === id)
      if (index !== -1) {
        activities.value[index] = normalizeActivity(updated)
      }
      return true
    } catch (err: any) {
      const errData = err?.data
      let message = errData?.message || err?.message || "Failed to update activity. Please try again."
      if (errData?.errors) {
        const details = Object.values(errData.errors).flat().join("; ")
        message += `: ${details}`
      }
      error.value = message
      return false
    } finally {
      saving.value = false
    }
  }

  async function removeActivity(id: number): Promise<boolean> {
    saving.value = true
    error.value = null

    try {
      await activityApi.remove(id)
      activities.value = activities.value.filter((a) => a.id !== id)
      return true
    } catch (err: any) {
      const message = err?.message || "Failed to delete activity. Please try again."
      error.value = message
      return false
    } finally {
      saving.value = false
    }
  }

  function loadSeedData(): void {
    activities.value = seedActivities.map((a) => normalizeActivity({ ...a }))
    error.value = null
  }

  function clearError(): void {
    error.value = null
  }

  function setPage(page: number): void {
    if (page >= 1 && page <= pagination.value.lastPage) {
      pagination.value.currentPage = page;
      loadActivities(page);
    }
  }

  return {
    activities, loading, saving, error, notes, notesLoading, pagination,
    getNotesByActivityId, loadNotes, addNote, updateNote, deleteNote,
    loadActivities, loadSeedData, createActivity, updateActivity, removeActivity, clearError, setPage,
  }
})
