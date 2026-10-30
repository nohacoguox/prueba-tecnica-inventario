import { Head, router, useForm } from '@inertiajs/react';
import { useState } from 'react';

type Producto = { id: number; codigo: string; nombre: string; activo: boolean; stock_actual: number };

export default function Index({ productos, filtros }: { productos: { data: Producto[] }; filtros: { busqueda?: string } }) {
    const form = useForm({ codigo: '', nombre: '', activo: true });
    const [busqueda, setBusqueda] = useState(filtros.busqueda ?? '');

    return (
        <>
            <Head title="Productos" />
            <div className="p-6 space-y-6">
                <h1 className="text-2xl font-bold">Productos</h1>
                <form onSubmit={(e) => { e.preventDefault(); form.post('/productos', { onSuccess: () => form.reset() }); }} className="flex gap-2">
                    <input placeholder="Código" value={form.data.codigo} onChange={(e) => form.setData('codigo', e.target.value)} className="border rounded px-3 py-2" />
                    <input placeholder="Nombre" value={form.data.nombre} onChange={(e) => form.setData('nombre', e.target.value)} className="border rounded px-3 py-2 flex-1" />
                    <button type="submit" disabled={form.processing} className="bg-black text-white rounded px-4 py-2">Crear</button>
                </form>
                {form.errors.codigo && <p className="text-red-500 text-sm">{form.errors.codigo}</p>}
                <input placeholder="Buscar..." value={busqueda} onChange={(e) => setBusqueda(e.target.value)} onKeyDown={(e) => e.key === 'Enter' && router.get('/productos', { busqueda })} className="border rounded px-3 py-2 w-full" />
                <table className="w-full border-collapse">
                    <thead><tr className="text-left border-b"><th className="py-2">Código</th><th>Nombre</th><th>Stock</th><th>Estado</th><th></th></tr></thead>
                    <tbody>
                        {productos.data.map((p) => (
                            <tr key={p.id} className="border-b">
                                <td className="py-2 font-mono">{p.codigo}</td>
                                <td>{p.nombre}</td>
                                <td className="font-bold">{p.stock_actual}</td>
                                <td>{p.activo ? 'Activo' : 'Inactivo'}</td>
                                <td className="flex gap-2 items-center py-2">
                                    <input type="number" min="1" id={`cant-${p.id}`} placeholder="Cant." className="border rounded px-2 py-1 w-20" />
                                    <button onClick={() => { const c = (document.getElementById(`cant-${p.id}`) as HTMLInputElement).value; router.post(`/productos/${p.id}/entrada`, { cantidad: c }); }} className="text-sm underline text-green-600">+Entrada</button>
                                    <button onClick={() => { const c = (document.getElementById(`cant-${p.id}`) as HTMLInputElement).value; router.post(`/productos/${p.id}/salida`, { cantidad: c }); }} className="text-sm underline text-red-600">-Salida</button>
                                    <button onClick={() => router.patch(`/productos/${p.id}/estado`)} className="text-sm underline">{p.activo ? 'Desactivar' : 'Activar'}</button>
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </>
    );
}

Index.layout = {
    breadcrumbs: [{ title: 'Productos', href: '/productos' }],
};
