# mfaktury

Klient API [mFaktury.cz](https://www.mfaktury.cz).

## Pokladna

Firma musí mít pokladnu v mFakturách zapnutou (*Nastavení → Pokladna*), jinak volání skončí chybou 403.
Chyby API vyhazuje Guzzle jako `ClientException`, podrobnosti jsou v těle odpovědi.

```php
use ADT\MFaktury\Entity\CashDocument;
use ADT\MFaktury\MFaktury;

$mFaktury = new MFaktury($apiKey);

$cashRegister = $mFaktury->listCashRegisters()->cash_registers[0]; // id, name, currency_code, balance…

// úhrada faktury, bez setAmount() vše, co zbývá uhradit
$document = $mFaktury->createCashDocument(
	(new CashDocument($cashRegister->id, $invoiceId))
		->setAmount(500)
		->setEet(true)
);

// doklad bez faktury
$mFaktury->createCashDocument(
	(new CashDocument($cashRegister->id))
		->setType(CashDocument::TYPE_EXPENSE)
		->setAmount(120)
		->setParty('Papírnictví')
		->setPurpose('Kancelářské potřeby')
);

// prodej za hotové bez faktury, 21 % DPH z celkové částky
$mFaktury->createCashDocument(
	(new CashDocument($cashRegister->id))
		->setType(CashDocument::TYPE_RECEIPT)
		->setAmount(1210)
		->setVatRate(21)
		->setPurpose('Prodej zboží')
);

$mFaktury->listCashDocuments(['invoice_id' => $invoiceId, 'is_cancelled' => false])->cash_documents;
$mFaktury->getCashDocument($document->id);
$mFaktury->cancelCashDocument($document->id);
```
