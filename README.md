Convenience macro for compiling Clojure syntax via [Squint](https://github.com/squint-cljs/squint) into JavaScript from [Phel](https://github.com/phel-lang/phel-lang/).

Invokes Node sub-process compiling string with Squint into JavaScript.

# Pre-requirements

PHP 8.4+, Composer, Node and NPM are required.
```
composer install
npm install
```

PHP installation should support sub-process creation which may not be case in average shared PHP hosting environment, otherwise Phel AOT compilation should be considered.

During runtime the generated JavaScript depends on Squint [core.js](https://github.com/squint-cljs/squint) implementing functions from Clojure standard library for other than most basic forms.

# REPL Example

```
$ ./vendor/bin/phel
user:1> (require squint :as js)
squint
user:2> (js/compile (def adder [x] (+ x 1)))
"var adder = (x + 1);\n"
user:4> (js/compile (map adder [1 2 3]))
"squint_core.map(adder, [1, 2, 3])"
```

# Web example with server-side compilation

The example page compiles its counter JavaScript with `squint/compile` when PHP
serves the request. A Phel router serves Squint's core module from
`node_modules` at `/squint-core.js`, so the collection functions used by the
counter need no CDN or vendored runtime. From the project root, run:

```sh
php -S localhost:8000 -t example
```

Then open [http://localhost:8000](http://localhost:8000) and use the
**Increment** button.

# Notes

Some clientside HTML strings handling could replaced with client-side Hiccup generation e.g. with https://esm.sh/@thi.ng/hiccup.
