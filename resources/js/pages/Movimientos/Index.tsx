import { Head, router, useForm, usePage } from '@inertiajs/react';
import { useState } from 'react';
import { Dialog, DialogContent, DialogDescription, DialogFooter, DialogHeader, DialogTitle } from '@/components/ui/dialog';
import { Button } from '@/components/ui/button';

type Movimiento = {
    id: number; tipo: string; cantidad: number; observacion: string | null;
    motivo: string | null; movimiento_revertido_id: number | null; created_at: string;
    producto: { id: number; nombre: string; codigo: string };
    usuario: { name: string } | null;
    reversion: { id: number } | null;
};

export default function Index({ movimientos, productos, filtros }: {
    movimientos: { data: Movimiento[] };
    productos: { id: number; nombre: string; codigo: string }[];
    filtros: { producto_id?: string; tipo?: string };
}) {
    const form = useForm({ motivo: '' });
    const [rev, setRev] = useState<Movimiento | null>(null);
    const confirmarRev = () => rev && form.post(`/movimientos/${rev.id}/revertir`, { onSuccess: () => { setRev(null); form.reset(); } });
    const badge = (t: string) => ({ entrada: 'bg-green-100 text-green-800', salida: 'bg-red-100 text-red-800', reversion: 'bg-yellow-100 text-yellow-800' }[t] ?? 'bg-gray-100');

    return (
        <>
            <Head title="Movimientos" />
            <div className="p-6 space-y-6">
                <h1 className="text-2xl font-bold">Historial de movimientos</h1>
                <div className="flex gap-2">
                    <select value={filtros.producto_id ?? ''} onChange={(e) => router.get('/movimientos', { ...filtros, producto_id: e.target.value || undefined })} className="border rounded px-3 py-2">
                        <option value="">Todos los productos</option>
                        {productos.map((p) => <option key={p.id} value={p.id}>{p.nombre}</option>)}
                    </select>
                    <select value={filtros.tipo ?? ''} onChange={(e) => router.get('/movimientos', { ...filtros, tipo: e.target.value || undefined })} className="border rounded px-3 py-2">
                        <option value="">Todos los tipos</option>
                        <option value="entrada">Entrada</option>
                        <option value="salida">Salida</option>
                        <option value="reversion">Reversión</option>
                    </select>
                </div>
                <table className="w-full border-collapse">
                    <thead><tr className="text-left border-b"><th className="py-2">ID</th><th className="py-2">Fecha</th><th>Tipo</th><th>Producto</th><th>Cant.</th><th>Usuario</th><th>Motivo/Obs.</th><th></th></tr></thead>
                    <tbody>
                        {movimientos.data.map((m) => (
                            <tr key={m.id} className="border-b">
                                <td className="py-2 text-sm">{m.id}</td>
                                <td className="py-2 text-sm">{new Date(m.created_at).toLocaleString()}</td>
                                <td><span className={`px-2 py-1 rounded text-xs ${badge(m.tipo)}`}>{m.tipo}</span></td>
                                <td>{m.producto.nombre}</td>
                                <td className="font-bold">{m.cantidad}</td>
                                <td className="text-sm">{m.usuario?.name}</td>
                                <td className="text-sm">
                                    {m.tipo === 'reversion'
                                        ? `Rev. a #${m.movimiento_revertido_id} · ${m.motivo}`
                                        : m.motivo ?? m.observacion ?? '—'}
                                    {m.reversion && <span className="text-xs text-gray-400 block">revertido por #{m.reversion.id}</span>}
                                </td>
                                <td>
                                    {m.tipo !== 'reversion' && !m.reversion && (
                                        <button onClick={() => setRev(m)} className="text-sm underline">Revertir</button>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>

            <Dialog open={!!rev} onOpenChange={() => setRev(null)}>
                <DialogContent>
                    <DialogHeader>
                        <DialogTitle>Revertir movimiento #{rev?.id}</DialogTitle>
                        <DialogDescription>
                            {rev && `Se creará una reversión que ${rev.tipo === 'entrada' ? 'restará' : 'devolverá'} ${rev.cantidad} a ${rev.producto.nombre}`}
                        </DialogDescription>
                    </DialogHeader>
                    <input autoFocus placeholder="Motivo (obligatorio)" value={form.data.motivo} onChange={(e) => form.setData('motivo', e.target.value)} className="border rounded px-3 py-2 w-full" />
                    {Object.values(form.errors).map((e, i) => <p key={i} className="text-red-500 text-sm">{e}</p>)}
                    <DialogFooter>
                        <Button variant="outline" onClick={() => setRev(null)}>Cancelar</Button>
                        <Button onClick={confirmarRev} disabled={!form.data.motivo}>Confirmar</Button>
                    </DialogFooter>
                </DialogContent>
            </Dialog>
        </>
    );
}

Index.layout = { breadcrumbs: [{ title: 'Movimientos', href: '/movimientos' }] };