<?php

namespace ADT\MFaktury\Entity;

/**
 * Pokladní doklad k vystavení. Bez invoiceId jsou povinné type, amount a purpose,
 * s invoiceId se nevyplněné údaje doplní z hrazeného dokladu (částka = vše, co zbývá uhradit).
 */
class CashDocument
{
	const TYPE_RECEIPT = 'receipt'; // příjmový
	const TYPE_EXPENSE = 'expense'; // výdajový

	protected int $cashRegisterId;
	protected ?int $invoiceId;
	protected ?string $type = null;
	protected ?float $amount = null;
	protected ?float $vatRate = null;
	protected ?string $party = null;
	protected ?string $purpose = null;
	protected ?\DateTimeInterface $issuedOn = null;
	protected ?bool $eet = null;
	protected ?\DateTimeInterface $paidAt = null;

	public function __construct(int $cashRegisterId, ?int $invoiceId = null)
	{
		$this->cashRegisterId = $cashRegisterId;
		$this->invoiceId = $invoiceId;
	}

	public function getCashRegisterId(): int
	{
		return $this->cashRegisterId;
	}

	public function setCashRegisterId(int $cashRegisterId): self
	{
		$this->cashRegisterId = $cashRegisterId;
		return $this;
	}

	public function getInvoiceId(): ?int
	{
		return $this->invoiceId;
	}

	public function setInvoiceId(?int $invoiceId): self
	{
		$this->invoiceId = $invoiceId;
		return $this;
	}

	public function getType(): ?string
	{
		return $this->type;
	}

	public function setType(?string $type): self
	{
		$this->type = $type;
		return $this;
	}

	public function getAmount(): ?float
	{
		return $this->amount;
	}

	/** Vždy kladná částka v měně pokladny, směr určuje type */
	public function setAmount(?float $amount): self
	{
		$this->amount = $amount;
		return $this;
	}

	public function getVatRate(): ?float
	{
		return $this->vatRate;
	}

	/**
	 * Sazba DPH v procentech, částka je včetně DPH. Jen u příjmu bez invoiceId, pro plátce DPH,
	 * v pokladně vedené v CZK a nejvýš do 10 000 Kč. Bez sazby je doklad bez DPH.
	 */
	public function setVatRate(?float $vatRate): self
	{
		$this->vatRate = $vatRate;
		return $this;
	}

	public function getParty(): ?string
	{
		return $this->party;
	}

	/** Od koho je platba přijata / komu je vyplacena, nepovinné */
	public function setParty(?string $party): self
	{
		$this->party = $party;
		return $this;
	}

	public function getPurpose(): ?string
	{
		return $this->purpose;
	}

	public function setPurpose(?string $purpose): self
	{
		$this->purpose = $purpose;
		return $this;
	}

	public function getIssuedOn(): ?\DateTimeInterface
	{
		return $this->issuedOn;
	}

	/** Datum dokladu, bez něj mFaktury dají den z paidAt, jinak dnešek */
	public function setIssuedOn(?\DateTimeInterface $issuedOn): self
	{
		$this->issuedOn = $issuedOn;
		return $this;
	}

	public function isEet(): ?bool
	{
		return $this->eet;
	}

	/** Evidovat platbu v EET. Provozovna a pokladna EET se berou z nastavení pokladny v mFakturách. */
	public function setEet(?bool $eet): self
	{
		$this->eet = $eet;
		return $this;
	}

	public function getPaidAt(): ?\DateTimeInterface
	{
		return $this->paidAt;
	}

	/** Datum a čas přijetí platby pro EET (jen se setEet(true)), musí být ve stejný den jako issuedOn */
	public function setPaidAt(?\DateTimeInterface $paidAt): self
	{
		$this->paidAt = $paidAt;
		return $this;
	}
}
