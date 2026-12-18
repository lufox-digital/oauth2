.. include:: ../Includes.txt

.. _installation:


Installation
============

The only way to install this extension is by using `Composer <https://getcomposer.org/>`__.
In your Composer based TYPO3 project root, just run:

.. code-block:: bash

   composer require mfc/oauth2

The extension needs an HTTP client for the requests to the identity provider, but does not decide which one:
it requires any implementation of ``php-http/client-implementation``. Make sure your project requires the adapter that
matches its Guzzle version, e.g. ``php-http/guzzle7-adapter`` for Guzzle 7 or ``php-http/guzzle8-adapter`` for
Guzzle 8.

Afterwards update the database schema and run the upgrade wizard ``mfcOauth2MigrateIdentifiers``, see
:ref:`identities-update`. This is required when you update from a version before the introduction of multiple
identities, otherwise nobody can log in with OAuth2.
