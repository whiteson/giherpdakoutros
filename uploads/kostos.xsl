<?xml version="1.0"?>
<xsl:stylesheet xmlns:xsl="http://www.w3.org/TR/WD-xsl">
  <xsl:template match="/">
    <HTML>
      <BODY>
        <TABLE style="font:8pt MS Sans Serif" border="1" CELLSPACING="0" CELLPADDING="1" BGCOLOR="#FFFFFF">
          <THEAD style="font:bold; background-color:#C0C0C0">
            <TR valign="top">
              <xsl:for-each select="/GRID/COLUMNS/COLUMN">
                <TD align="left">
                  <xsl:attribute name="width"><xsl:value-of select="@Width"/></xsl:attribute>
                  <xsl:value-of select="@Caption"/>
                </TD>
              </xsl:for-each>
            </TR>
          </THEAD>
          <xsl:for-each select="GRID/ROWS/ROW">
          <TR valign="top">
            <TD align="left">
              <xsl:value-of select="@grdColABBR"/>
              <xsl:if test="@grdColABBR[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColNAME"/>
              <xsl:if test="@grdColNAME[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColGROSSPRICE"/>
              <xsl:if test="@grdColGROSSPRICE[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColMeuIdBasicDescr"/>
              <xsl:if test="@grdColMeuIdBasicDescr[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColIncIdGross"/>
              <xsl:if test="@grdColIncIdGross[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColIncIdRetail"/>
              <xsl:if test="@grdColIncIdRetail[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColExpIdPurchases"/>
              <xsl:if test="@grdColExpIdPurchases[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColBAL"/>
              <xsl:if test="@grdColBAL[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColSuaName"/>
              <xsl:if test="@grdColSuaName[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColRemarks"/>
              <xsl:if test="@grdColRemarks[.='']">&#160;</xsl:if>
            </TD>
            <TD align="left">
              <xsl:value-of select="@grdColMayTransact"/>
              <xsl:if test="@grdColMayTransact[.='']">&#160;</xsl:if>
            </TD>
          </TR>
          </xsl:for-each>
        </TABLE>
      </BODY>
    </HTML>
  </xsl:template>
</xsl:stylesheet>
