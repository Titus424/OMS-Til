import { useEffect, useState } from 'react'

type Order = {
  id: number
  shopify_order_id: string
  customer_name?: string
  status: string
}

export default function Orders() {
  const [orders, setOrders] = useState<Order[]>([])
  const [error, setError] = useState('')

  useEffect(() => {
    const load = async () => {
      try {
        const res = await fetch('http://localhost:8000/api/orders?assigned=1', { credentials: 'include' })
        if (res.status === 401) {
          window.location.href = '/login'
          return
        }
        if (!res.ok) throw new Error('Failed to load orders')
        const data = await res.json()
        setOrders(data.data || [])
      } catch (e: any) {
        setError(e.message)
      }
    }
    load()
  }, [])

  return (
    <div className="p-6">
      <h1 className="text-2xl font-semibold">My Orders</h1>
      {error && <div className="text-red-600 text-sm">{error}</div>}
      <div className="mt-4 grid gap-2">
        {orders.map((o) => (
          <div key={o.id} className="border rounded p-3 flex items-center justify-between">
            <div>
              <div className="font-medium">#{o.shopify_order_id}</div>
              <div className="text-sm text-gray-500">{o.customer_name}</div>
            </div>
            <div className="text-xs uppercase tracking-wide">{o.status}</div>
          </div>
        ))}
      </div>
    </div>
  )
}
