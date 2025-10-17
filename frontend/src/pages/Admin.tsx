import { useEffect, useState } from 'react'

type Staff = { id: number; name: string; email: string }

export default function Admin() {
  const [staff, setStaff] = useState<Staff[]>([])
  const [error, setError] = useState('')

  useEffect(() => {
    const load = async () => {
      try {
        const res = await fetch('http://localhost:8000/api/admin/staff', { credentials: 'include' })
        if (res.status === 401) {
          window.location.href = '/login'
          return
        }
        if (!res.ok) throw new Error('Failed to load staff')
        setStaff(await res.json())
      } catch (e: any) {
        setError(e.message)
      }
    }
    load()
  }, [])

  return (
    <div className="p-6">
      <h1 className="text-2xl font-semibold">Admin</h1>
      {error && <div className="text-red-600 text-sm">{error}</div>}
      <ul className="mt-4 space-y-2">
        {staff.map((s) => (
          <li key={s.id} className="border rounded p-3">
            <div className="font-medium">{s.name}</div>
            <div className="text-sm text-gray-500">{s.email}</div>
          </li>
        ))}
      </ul>
    </div>
  )
}
