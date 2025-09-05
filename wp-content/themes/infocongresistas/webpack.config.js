const path = require("path");

module.exports = {
  context: __dirname,
  entry: "./assets/js/main.js",
  output: {
    path: path.resolve(__dirname, "assets/js/production"),
    filename: "bundle.js",
  },
  target: ['web', 'es5'],
  module: {
    rules: [
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: {
          loader: 'babel-loader',
          options: {
            presets: [
                ['@babel/preset-env', {
                    targets: {
                        "ie": "11"
                    }
                }]
            ]
        }
        },
        
      },
    ],
  },
};
