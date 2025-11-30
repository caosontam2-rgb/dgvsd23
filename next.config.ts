import type { NextConfig } from 'next';

const nextConfig: NextConfig = {
    reactCompiler: false,
    poweredByHeader: false,
    output: 'export',
    images: {
        unoptimized: true
    },
    experimental: {
        serverComponentsHmrCache: false
    }
};

export default nextConfig;
