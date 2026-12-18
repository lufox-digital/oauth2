.. include:: ../Includes.txt

.. _installation:


Installation
============

The only way to install this extension is by using `Composer <https://getcomposer.org/>`__.
In your Composer based TYPO3 project root, run the command for your Guzzle version from
:ref:`installation-http-adapter`, which installs the extension together with the HTTP client adapter it needs.


.. _installation-http-adapter:

HTTP client adapter
-------------------

The extension needs an HTTP client for the requests to the identity provider, but does not decide which one:
it requires any implementation of ``php-http/client-implementation``. **Your project has to require the HTTPlug
adapter that matches the Guzzle version installed with TYPO3.** Install it together with the extension:

.. list-table::
   :header-rows: 1
   :widths: 15 25 60

   * - TYPO3
     - Guzzle
     - Command
   * - 13.4
     - 7
     - ``composer require mfc/oauth2 php-http/guzzle7-adapter``
   * - 14.x
     - 7
     - ``composer require mfc/oauth2 php-http/guzzle7-adapter``
   * - 14.x
     - 8
     - ``composer require mfc/oauth2 php-http/guzzle8-adapter``

TYPO3 14 allows Guzzle 7 as well as Guzzle 8. Find out which one your project uses with:

.. code-block:: bash

   composer show guzzlehttp/guzzle

The adapters exclude each other through their Guzzle requirement: ``guzzle7-adapter`` does not install with
Guzzle 8 and ``guzzle8-adapter`` not with Guzzle 7, Composer refuses the wrong one. Without any adapter, Composer
reports that nothing provides ``php-http/client-implementation``.

.. note::

   Earlier versions of the extension required ``php-http/guzzle7-adapter`` themselves. If you update from such a
   version and do not require an adapter in your own ``composer.json``, Composer removes the adapter and the update
   fails. Add the adapter as shown above.



After installing or updating
----------------------------

Update the database schema and run the upgrade wizard ``mfcOauth2MigrateIdentifiers``, see
:ref:`identities-update`. This is required when you update from a version before the introduction of multiple
identities, otherwise nobody can log in with OAuth2.
