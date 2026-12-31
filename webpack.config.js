const fs = require('fs');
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
 *
 * The package for WordPress.org leaves out the files in FULL_ONLY, and the build puts Nothing.js in
 * their place. `--env source=<folder>` builds from another copy of src/settings.
 */
const FULL_ONLY = ['Promo', 'Snippets'];

module.exports = (env, argv) => {
    const isProduction = argv.mode === 'production';
    const suffix = isProduction ? '.min' : '';
    const source = path.resolve(__dirname, (env && env.source) || 'src/settings');
    const absent = FULL_ONLY.filter((name) => !fs.existsSync(path.join(source, `${name}.js`)));

    return {
        mode: isProduction ? 'production' : 'development',
        entry: {
            settings: path.join(source, 'index.js'),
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
        resolve: { modules: [path.join(__dirname, 'node_modules'), 'node_modules'] },
        module: {
            rules: [
                {
                    test: /\.js$/,
                    exclude: /node_modules/,
                    use: {
                        loader: 'babel-loader',
                        options: { babelrc: false, presets: [require.resolve('@babel/preset-env'), require.resolve('@babel/preset-react')] },
                    },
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
            ...absent.map((name) => new webpack.NormalModuleReplacementPlugin(new RegExp(`^\\./${name}$`), './Nothing')),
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
