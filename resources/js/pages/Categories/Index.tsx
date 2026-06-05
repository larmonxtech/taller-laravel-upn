import React from 'react';

export default function Index({ categories }: { categories: any }) {
    return (
        <div>
            <h1>Categories</h1>
            <ul>
                {categories.map((category: any) => (
                    <li key={category.id}>{category.id} - {category.name} - {category.description}</li>
                ))}
            </ul>
        </div>
    );
}