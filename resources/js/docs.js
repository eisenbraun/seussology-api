import { createApiReference } from '@scalar/api-reference';
import '@scalar/api-reference/style.css';

/**
 * API documentation rendered from public/openapi.yaml. Scalar generates the
 * request examples; JavaScript fetch is shown by default.
 */
createApiReference('#api-reference', {
    url: '/openapi.yaml',
    defaultHttpClient: { targetKey: 'js', clientKey: 'fetch' },
    persistAuth: true,
    showDeveloperTools: 'never',
    // Keep the docs self-contained: no telemetry, external fonts, or hosted AI/MCP features.
    telemetry: false,
    withDefaultFonts: false,
    agent: { disabled: true },
    mcp: { disabled: true },
});
