import apiClient from "../../../services/api"

export interface NoteData {
  id: number
  activity_id: number
  content: string
  created_by: string
  created_at: string
  updated_at: string
  edit_history: { content: string; edited_at: string; edited_by: string }[]
}

const noteApi = {
  async getAll(activityId: number): Promise<NoteData[]> {
    const { data: response } = await apiClient.get(`/activities/${activityId}/notes`)
    return response?.data ?? []
  },

  async create(activityId: number, content: string): Promise<NoteData> {
    const { data: response } = await apiClient.post(`/activities/${activityId}/notes`, { content })
    return response?.data ?? response
  },

  async update(noteId: number, content: string): Promise<NoteData> {
    const { data: response } = await apiClient.put(`/activity-notes/${noteId}`, { content })
    return response?.data ?? response
  },

  async remove(noteId: number): Promise<void> {
    await apiClient.delete(`/activity-notes/${noteId}`)
  },
}

export default noteApi
