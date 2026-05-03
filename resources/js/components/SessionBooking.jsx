import React, { useState, useEffect } from 'react';

export default function SessionBooking({ sessionId }) {
    const [session, setSession] = useState(null);
    const [loading, setLoading] = useState(true);
    const [booking, setBooking] = useState(false);
    const [error, setError] = useState(null);
    const [success, setSuccess] = useState(null);

    useEffect(() => {
        fetchSession();
    }, [sessionId]);

    const fetchSession = async () => {
        try {
            const response = await fetch(`/api/sessions/collectives`);            
            if (!response.ok) throw new Error('Erreur de chargement');
            
            const data = await response.json();
            const foundSession = data.find(s => s.id === sessionId);
            setSession(foundSession || null);
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const handleBooking = async () => {
        setBooking(true);
        setError(null);
        setSuccess(null);

        try {
            const response = await fetch(`/api/reservations/collective/${sessionId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                }
            });

            const data = await response.json();

            if (!response.ok) {
                throw new Error(data.message || 'Erreur lors de la réservation');
            }

            setSuccess('Réservation confirmée! Vous recevrez un email de confirmation.');
            fetchSession(); // Refresh session data
        } catch (err) {
            setError(err.message);
        } finally {
            setBooking(false);
        }
    };

    if (loading) return <div className="text-center p-4">Chargement...</div>;
    if (!session) return <div className="text-red-500 p-4">Session introuvable</div>;

    return (
        <div className="bg-white rounded-lg shadow-md p-6 max-w-lg mx-auto">
            <h2 className="text-2xl font-bold mb-4">{session.titre}</h2>
            
            <div className="grid grid-cols-2 gap-4 mb-6">
                <div>
                    <span className="text-gray-500 text-sm">Coach</span>
                    <p className="font-medium">{session.coach}</p>
                </div>
                <div>
                    <span className="text-gray-500 text-sm">Salle</span>
                    <p className="font-medium">{session.salle}</p>
                </div>
                <div>
                    <span className="text-gray-500 text-sm">Date & Heure</span>
                    <p className="font-medium">{new Date(session.date_heure).toLocaleString('fr-FR')}</p>
                </div>
                <div>
                    <span className="text-gray-500 text-sm">Places</span>
                    <p className="font-medium">
                        {session.places_inscrits} / {session.places_totales}
                        {session.places_restantes > 0 && (
                            <span className="text-green-600 text-sm ml-2">
                                ({session.places_restantes} restantes)
                            </span>
                        )}
                    </p>
                </div>
            </div>

{session.image_url && (
                <img 
                    src={session.image_url} 
                    alt={session.salle}
                    className="w-full h-48 object-cover rounded-lg mb-6"
                    onError={(e) => {
                        e.target.onerror = null; 
                        e.target.src = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgNDAwIDIwMCI+PHJlY3Qgd2lkdGg9IjQwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiMxRjFGMUYiLz48Y2lyY2xlIGN4PSIyMDAiIGN5PSI4MCIgciA9IjQwIiBmaWxsPSIjRjVGNUY1IiBvcGFjaXR5PSIwLjIiLz48Y2lyY2xlIGN4PSIzMDAiIGN5PSIxMjAiIHI9IjMwIiBmaWxsPSIjRThFQUNBIiBvcGFjaXR5PSIwLjIiLz48cGF0aCBkPSJNMjAwIDEwMCBMIDIwMCAxMjAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iI0U4RUFDQSIgc3Ryb2tlLXdpZHRoPSI0Ii8+PHBhdGggZD0iTTE1MCAxMDAgTCAyNTAgMTAwIiBmaWxsPSJub25lIiBzdHJva2U9IiNFOEVBQ0EiIHN0cm9rZS13aWR0aD0iNCIvPjx0ZXh0IHg9IjE1MCIgeT0iMTYwIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZCIgZm9udC1zaXplPSIyNCIgZmlsbD0iI0U4RUFDQSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+QUtUSVZJVFk8L3RleHQ+PHJlY3QgeD0iMTUwIiB5PSIxNzAiIHdpZHRoPSIxMDAiIGhlaWdodD0iNDAiIHJnYmlzPSIxIiBzdHJva2U9IiM5QTI1MUYiIHN0cm9rZS13aWR0aD0iMiIgZmlsbD0ibm9uZSIvPjx0ZXh0IHg9IjUwIiB5PSIxOTAiIGZvbnQtZmFtaWx5PSJzYW5zLXNlcmlpIiBmb250LXNpemU9IjE2IiBmaWxsPSIjOUEyNTFGIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5JbWFnZSBOb3QgRm91bmQ8L3RleHQ+PC9zdmc+';
                    }}
                />
            )}

            {error && (
                <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {error}
                </div>
            )}

            {success && (
                <div className="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                    {success}
                </div>
            )}

            {session.est_complet ? (
                <button
                    disabled
                    className="w-full bg-gray-400 text-white py-3 px-4 rounded cursor-not-allowed"
                >
                    Session Complète
                </button>
            ) : (
                <button
                    onClick={handleBooking}
                    disabled={booking}
                    className={`w-full py-3 px-4 rounded text-white transition ${
                        booking 
                            ? 'bg-gray-400 cursor-not-allowed' 
                            : 'bg-blue-600 hover:bg-blue-700'
                    }`}
                >
                    {booking ? 'Réservation en cours...' : 'Réserver'}
                </button>
            )}
        </div>
    );
}
