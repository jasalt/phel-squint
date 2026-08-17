Convenience macro for compiling Clojure syntax via [Squint](https://github.com/squint-cljs/squint) into JavaScript from [Phel](https://github.com/phel-lang/phel-lang/).

Invokes Node sub-process compiling string with Squint into JavaScript.

# Requirements

PHP 8.4+, Composer, Node.js, and npm are required. PHP must support
sub-process creation (`proc_open`), because the macro invokes Node.js during
Phel compilation.

Install the dependencies from the repository root:

```sh
composer install
npm install
```

The generated JavaScript uses Squint's [core.js](https://github.com/squint-cljs/squint)
runtime for collection and standard-library functions. See how it can be loaded into a web page in `example/entry.phel`.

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

# Web integration example

`example/entry.phel` demonstrates a small browser application assembled from
Phel:

- `phel.html` renders the HTML page and links `example/style.css`.
- `squint/compile` compiles the counter and polling JavaScript on the server.
- `phel.router` serves `/` and `/server-time` and exposes the npm-installed
  Squint runtime at `/squint-core.js`.
- The browser records click times and can poll the PHP server clock over JSON.

Start PHP's built-in server from the project root:

```sh
php -S localhost:8000 -t example
```

Then open [http://localhost:8000](http://localhost:8000). The built-in server
uses `example/index.php` as the front controller for the Phel routes. The
server-time polling checkbox is disabled initially.

This is an integration example, not a production deployment pattern: each
request can involve Phel and Squint compilation, and the runtime is read from
`node_modules`. For production, consider Phel AOT compilation and a proper
static-asset server.

# Validation

```sh
composer validate --no-check-publish
./vendor/bin/phel balance example/entry.phel
./vendor/bin/phel lint example/entry.phel
php -l example/index.php
```

The repository includes `composer.lock` and `package-lock.json`; keep both
updated when changing dependencies.
