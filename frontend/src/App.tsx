import { useEffect, useState } from 'react'
import './App.css'

function App() {
  const [apiStatus, setApiStatus] = useState<string>('checking...')

  useEffect(() => {
    const check = async () => {
      try {
        // Hit Laravel up route as a basic health check
        const res = await fetch('http://localhost:8000/up', { credentials: 'include' })
        setApiStatus(res.ok ? 'Backend reachable' : `Backend error: ${res.status}`)
      } catch (e) {
        setApiStatus('Backend not reachable')
      }
    }
    check()
  }, [])

  return (
    <div className="p-6">
      <h1 className="text-2xl font-semibold">OMS Frontend</h1>
      <p className="text-sm text-gray-500">Status: {apiStatus}</p>
    </div>
  )
}

export default App
