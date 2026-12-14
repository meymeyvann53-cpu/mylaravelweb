
import React from 'react';
import { createRoot } from 'react-dom/client';

import SplashCursor from './components/SplashCursor';

function SplashApp() {
    return (
        <SplashCursor
            rainbow={false}
            colors={['#6635ee']}
            colorSpeed={0}
            intensity={0.7}
            size={0.5}
            force={0.7}
            swirl={2}
            trail={0.8}
            momentum={0.8}
            shading={0.7}
            glow={0.1}
            quality="medium"
            clickSplash={true}
            intro={true}
            contained={false}
            theme="dark"
            zIndex={0}
        />
    );
}

const container = document.getElementById('splash-cursor-root');

if (container) {
    const root = createRoot(container);

    root.render(
        <React.StrictMode>
            <SplashApp />
        </React.StrictMode>
    );
}
