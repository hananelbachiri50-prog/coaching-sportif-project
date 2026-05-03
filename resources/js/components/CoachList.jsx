import React, { useState, useEffect } from 'react';

export default function CoachList() {
    const [coaches, setCoaches] = useState([]);
    const [loading, setLoading] = useState(true);
    const [error, setError] = useState(null);

    useEffect(() => {
        fetchCoaches();
    }, []);

    const fetchCoaches = async () => {
        try {
            const response = await fetch('/api/chat/coaches', {
                headers: {
                    'Accept': 'application/json',
                    'Authorization': `Bearer ${localStorage.getItem('token')}`
                }
            });
            
            if (!response.ok) throw new Error('Erreur de chargement des coaches');
            
            const data = await response.json();
            setCoaches(data);
        } catch (err) {
            setError(err.message);
        } finally {
            setLoading(false);
        }
    };

    const handleContactCoach = (coachId) => {
        window.location.href = `/client/chat/${coachId}`;
    };

    if (loading) return <div className="text-center p-4">Chargement...</div>;
    if (error) return <div className="text-red-500 p-4">{error}</div>;

    return (
        <div className="container mx-auto p-4">
            <h2 className="text-2xl font-bold mb-6">Nos Coaches</h2>
            
            {coaches.length === 0 ? (
                <div className="text-gray-500 text-center p-4">
                    Aucun coach disponible
                </div>
            ) : (
                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    {coaches.map((coach) => (
                        <div key={coach.id} className="bg-white rounded-lg shadow-md p-4">
                            <div className="flex items-center mb-4">
                                <div className="w-16 h-16 bg-gray-300 rounded-full flex items-center justify-center text-xl font-bold text-gray-700">
                                    {coach.nom ? coach.nom.charAt(0).toUpperCase() : '?'}
                                </div>
                                <div className="ml-4">
                                    <h3 className="text-lg font-semibold">{coach.nom}</h3>
                                    <span className="text-sm text-green-600">Coach Certifié</span>
                                </div>
                            </div>
                            
                            {coach.bio && (
                                <p className="text-gray-600 text-sm mb-4">{coach.bio}</p>
                            )}
                            
                            <button
                                onClick={() => handleContactCoach(coach.id)}
                                className="w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition"
                            >
                                Contacter le Coach
                            </button>
                        </div>
                    ))}
                </div>
            )}
        </div>
    );
}
