import React, { useState } from 'react';

/**
 * ActivityImage Component
 * 
 * A reusable image component that:
 * - Displays activity/session images with full absolute URLs
 * - Shows a placeholder/fallback image if the activity image is missing or fails to load
 * - Handles both relative and absolute URLs
 * 
 * @param {Object} props
 * @param {string} props.src - The image source (URL or relative path)
 * @param {string} props.alt - Alt text for accessibility
 * @param {string} [props.placeholderSrc] - Fallback image URL (optional)
 * @param {string} [props.baseUrl] - Base URL for prepending to relative paths
 * @param {string} [props.className] - Additional CSS classes
 * @param {Object} [props.style] - Inline styles
 */
export default function ActivityImage({ 
    src, 
    alt = 'Activity Image', 
    placeholderSrc = null,
    baseUrl = 'http://127.0.0.1:8000', // Default Laravel dev server URL
    className = '',
    style = {},
    ...props 
}) {
    const [imageError, setImageError] = useState(false);

// Default fitness-themed placeholder image (inline SVG data URI)
    const defaultPlaceholder = 'data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MDAiIGhlaWdodD0iMjAwIiB2aWV3Qm94PSIwIDAgNDAwIDIwMCI+PHJlY3Qgd2lkdGg9IjQwMCIgaGVpZ2h0PSIyMDAiIGZpbGw9IiMxRjFGMUYiLz48Y2lyY2xlIGN4PSIyMDAiIGN5PSI4MCIgciA9IjQwIiBmaWxsPSIjRjVGNUY1IiBvcGFjaXR5PSIwLjIiLz48Y2lyY2xlIGN4PSIzMDAiIGN5PSIxMjAiIHI9IjMwIiBmaWxsPSIjRThFQUNBIiBvcGFjaXR5PSIwLjIiLz48cGF0aCBkPSJNMjAwIDEwMCBMIDIwMCAxMjAiIGZpbGw9Im5vbmUiIHN0cm9rZT0iI0U4RUFDQSIgc3Ryb2tlLXdpZHRoPSI0Ii8+PHBhdGggZD0iTTE1MCAxMDAgTCAyNTAgMTAwIiBmaWxsPSJub25lIiBzdHJva2U9IiNFOEVBQ0EiIHN0cm9rZS13aWR0aD0iNCIvPjx0ZXh0IHg9IjE1MCIgeT0iMTYwIiBmb250LWZhbWlseT0ic2Fucy1zZXJpZCIgZm9udC1zaXplPSIyNCIgZmlsbD0iI0U4RUFDQSIgdGV4dC1hbmNob3I9Im1pZGRsZSI+QUtUSVZJVFk8L3RleHQ+PHJlY3QgeD0iMTUwIiB5PSIxNzAiIHdpZHRoPSIxMDAiIGhlaWdodD0iNDAiIHJnYmlzPSIxIiBzdHJva2U9IiM5QTI1MUYiIHN0cm9rZS13aWR0aD0iMiIgZmlsbD0ibm9uZSIvPjx0ZXh0IHg9IjUwIiB5PSIxOTAiIGZvbnQtZmFtaWx5PSJzYW5zLXNlcmlpIiBmb250LXNpemU9IjE2IiBmaWxsPSIjOUEyNTFGIiB0ZXh0LWFuY2hvcj0ibWlkZGxlIj5JbWFnZSBOb3QgRm91bmQ8L3RleHQ+PC9zdmc+';

// CDN fallback for Cross Training - high quality image
    const cdnFallbackUrl = 'https://images.unsplash.com/photo-1517836357463-d25dfeac3438?q=80&w=1000&auto=format&fit=crop';

// Resolve the full image URL with .avif support and CDN fallback
    const getFullImageUrl = (imageSrc, activityType = null) => {
        if (!imageSrc) return cdnFallbackUrl;
        
        // Already absolute URL (http/https) - return directly
        // This handles URLs from API like http://localhost/images/salles/cardio.jpg
        if (imageSrc.startsWith('http://') || imageSrc.startsWith('https://')) {
            return imageSrc;
        }
        
        // Relative path: if imageSrc already contains images/salles/, use as-is
        if (imageSrc.startsWith('images/salles/')) {
            return `${baseUrl}/${imageSrc}`;
        }
        
        // Plain filename (.jpg, .jpeg, .png, .webp, .avif, .gif) - prepend images/salles/
        const fullUrl = `${baseUrl}/images/salles/${imageSrc}`;
        
        // Return the constructed URL; onError handler will use CDN fallback if 404
        return fullUrl;
    };

// Determine which image to show with CDN fallback
    const imageUrl = getFullImageUrl(src);
    const finalSrc = imageError || !src 
        ? (placeholderSrc || cdnFallbackUrl)
        : imageUrl;

    // Handle image load error - use CDN fallback for 404 responses
    const handleError = (e) => {
        if (!imageError) {
            setImageError(true);
            // Set CDN fallback as the new source
            e.target.src = cdnFallbackUrl;
        }
        // Prevent infinite loop by calling onError only once
        e.target.onError = null;
    };

    return (
        <img
            src={finalSrc}
            alt={alt}
            className={className}
            style={style}
            onError={handleError}
            {...props}
        />
    );
}

/**
 * ActivityCard Component
 * 
 * A complete card component for displaying activity/session information
 * with image handling and fallback.
 * 
 * @param {Object} props
 * @param {Object} props.session - Session data object
 * @param {string} [props.session.image_url] - Image URL from API
 * @param {string} [props.session.titre] - Session title
 * @param {string} [props.session.salle] - Salle name
 * @param {Function} [props.onBook] - Booking callback
 */
export function ActivityCard({ session, onBook }) {
    const baseUrl = import.meta.env.VITE_API_URL || 'http://127.0.0.1:8000';
    
    return (
        <div className="bg-white rounded-lg shadow-md overflow-hidden">
            <ActivityImage
                src={session.image_url}
                alt={session.titre || 'Activity Image'}
                baseUrl={baseUrl}
                className="w-full h-48 object-cover"
            />
            <div className="p-4">
                <h3 className="text-lg font-semibold">{session.titre}</h3>
                <p className="text-gray-600 text-sm">{session.salle}</p>
                {onBook && (
                    <button
                        onClick={() => onBook(session)}
                        className="mt-3 w-full bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700 transition"
                    >
                        Réserver
                    </button>
                )}
            </div>
        </div>
    );
}
