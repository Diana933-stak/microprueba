const BASE_URL = 'http://localhost:8000/api';
export async function apiFetch(path, options = {}) {
  const res = await fetch(`${BASE_URL}${path}`, {headers: {'Content-Type':'application/json'}, ...options});
  const data = await res.json();
  if (!res.ok || !data.success) throw new Error(data.message || 'Error encontrado');
  return data.data;
}
