const path = require('path');
const webpack = require('webpack');
const MiniCssExtractPlugin = require('mini-css-extract-plugin');
const TerserPlugin = require('terser-webpack-plugin');
const CssMinimizerPlugin = require('css-minimizer-webpack-plugin');

/**
 * Builds the settings application: src/settings -> assets/settings/settings.js and .css.
 * A production build writes settings.min.js and settings.min.css beside them.
 *
 * React comes from WordPress (script handles "react" and "react-dom") and is not bundled.
 */
module.exports = (env, argv) => {
    const isProduction = argv.mode === 'production';
    const suffix = isProduction ? '.min' : '';

    return {
        mode: isProduction ? 'production' : 'development',
        entry: {
            settings: './src/settings/index.js',
        },
        output: {
            path: path.resolve(__dirname, 'assets/settings'),
            filename: `[name]${suffix}.js`,
        },
        externals: {
            react: 'React',
            'react-dom': 'ReactDOM',
            'react-dom/client': 'ReactDOM',
        },
        module: {
            rules: [
                {
                    test: /\.js$/,
                    exclude: /node_modules/,
                    use: 'babel-loader',
                },
                {
                    test: /\.css$/,
                    use: [
                        MiniCssExtractPlugin.loader,
                        { loader: 'css-loader', options: { importLoaders: 1 } },
                        { loader: 'postcss-loader', options: { postcssOptions: { plugins: [require('autoprefixer')] } } },
                    ],
                },
            ],
        },
        plugins: [
            new MiniCssExtractPlugin({ filename: `[name]${suffix}.css` }),
            new webpack.optimize.LimitChunkCountPlugin({ maxChunks: 1 }),
        ],
        optimization: {
            minimizer: [
                new TerserPlugin({
                    terserOptions: { format: { comments: false }, compress: { drop_console: true } },
                    extractComments: false,
                }),
                new CssMinimizerPlugin(),
            ],
        },
        performance: { hints: false },
        devtool: false,
    };
};
