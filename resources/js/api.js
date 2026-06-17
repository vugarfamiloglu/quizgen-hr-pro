import axios from 'axios';

const j = (p) => axios.get(p).then((r) => r.data);

export const api = {
  login: (email, password) => axios.post('/api/login', { email, password }).then((r) => r.data),
  logout: () => axios.post('/api/logout'),

  dashboard: () => j('/api/dashboard'),

  quizzes: () => j('/api/quizzes'),
  quiz: (id) => j(`/api/quizzes/${id}`),
  createQuiz: (b) => axios.post('/api/quizzes', b).then((r) => r.data),
  updateQuiz: (id, b) => axios.put(`/api/quizzes/${id}`, b).then((r) => r.data),
  deleteQuiz: (id) => axios.delete(`/api/quizzes/${id}`),
  addQuestion: (id, b) => axios.post(`/api/quizzes/${id}/questions`, b).then((r) => r.data),
  deleteQuestion: (id) => axios.delete(`/api/questions/${id}`),

  assign: (id, userIds) => axios.post(`/api/quizzes/${id}/assign`, { user_ids: userIds }).then((r) => r.data),
  myAttempts: () => j('/api/my-attempts'),
  take: (id) => j(`/api/quizzes/${id}/take`),
  submit: (id, answers) => axios.post(`/api/quizzes/${id}/submit`, { answers }).then((r) => r.data),
  results: (quizId) => j(`/api/results${quizId ? `?quiz_id=${quizId}` : ''}`),

  users: () => j('/api/users'),
  createUser: (b) => axios.post('/api/users', b).then((r) => r.data),
  deleteUser: (id) => axios.delete(`/api/users/${id}`),

  exportResults: (quizId) => `/api/export/results${quizId ? `?quiz_id=${quizId}` : ''}`,
};
