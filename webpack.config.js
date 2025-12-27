// webpack.config.js
const path = require("path");
const RemoveEmptyScriptsPlugin = require("webpack-remove-empty-scripts");
const base = require("@wordpress/scripts/config/webpack.config");

// Detect context
const isServe = Boolean(process.env.WEBPACK_SERVE);
const isProd = process.env.NODE_ENV === "production";

// IMPORTANT:
// - Avoids double dev-servers that fight each other.
// - Avoids infinite rebuilds from writeToDisk + liveReload loops.
module.exports = {
  ...base,

  mode: isProd ? "production" : "development",

  // Keep your source files in /assets
  context: path.resolve(__dirname, "assets"),

  // Your single bundle (CSS is extracted by @wordpress/scripts)
  entry: ["./main.js", "./main.scss"],

  // Helpful in dev; cheap in prod to keep bundles smaller
  devtool: isProd ? "source-map" : "eval-cheap-module-source-map",

  // Don’t spam rebuilds on file saves from some editors
  watchOptions: {
    ignored: /node_modules/,
  },

  // Only define devServer when actually running `webpack serve`
  ...(isServe
    ? {
        devServer: {
          static: {
            directory: path.join(__dirname, "assets"),
          },
          client: {
            overlay: false, // show errors in console instead of fullscreen overlay
          },
          hot: false,       // avoid HMR if your theme/plugins reload PHP anyway
          liveReload: true, // fine with in-memory; DO NOT combine with writeToDisk
          compress: true,
          devMiddleware: {
            // keep in-memory to prevent liveReload loops
            writeToDisk: false,
          },
        },
      }
    : {}),

  plugins: [
    // keep the base plugins first
    ...base.plugins,

    // removes empty JS files created by CSS-only entries
    new RemoveEmptyScriptsPlugin({
      stage: RemoveEmptyScriptsPlugin.STAGE_AFTER_PROCESS_PLUGINS,
    }),
  ],
};
